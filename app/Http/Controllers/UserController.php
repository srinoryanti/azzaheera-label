<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(){
        $userId = Auth::user()->id;
        $base = Order::where('user_id', $userId);

        $totalPesanan = (clone $base)->count();
        $aktif = (clone $base)->whereIn('status', ['waiting_verification', 'pending_payment', 'ordered', 'processing', 'shipped'])->count();
        $selesai = (clone $base)->where('status', 'delivered')->count();

        $recentOrders = Order::withCount('orderItems')
            ->select('id', 'name', 'phone', 'subtotal', 'total', 'status', 'created_at', 'delivered_date')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('user.index', compact('totalPesanan', 'aktif', 'selesai', 'recentOrders'));
    }

    public function orders()
    {
        $orders = Order::withCount('orderItems')
            ->select('id','name','phone','subtotal','total','status','created_at','delivered_date')
            ->where('user_id', Auth::user()->id)->latest()->paginate(10);
        return view('user.orders', compact('orders'));
    }

    public function order_details($order_id){
        $order = Order::withCount('orderItems')->where('user_id', Auth::user()->id)->where('id', $order_id)->first();
        if($order)
        {
            $orderItems = OrderItem::with(['product' => function($q){ $q->select('id','name','slug','image','SKU','brand_id','category_id'); }, 'product.brand:id,name', 'product.category:id,name'])
                ->where('order_id', $order->id)->orderBy('id')->paginate(12);
            $transaction = Transaction::where('order_id', $order->id)->first();
            return view('user.order-details', compact('order', 'orderItems', 'transaction'));
        }else{
            abort(404);
        }
    }

    public function order_cancel(Request $request)
    {
        $result = DB::transaction(function () use ($request) {
            $order = Order::where('id', $request->order_id)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->status === 'canceled') {
                return 'already_canceled';
            }
            if (!in_array($order->status, ['pending_payment', 'waiting_verification', 'ordered'], true)) {
                return 'not_cancellable';
            }

            $transaction = $order->transaction()->lockForUpdate()->first();
            // Order Midtrans (pending_payment / sudah dibayar=ordered) tidak bisa
            // dibatalkan sendiri — harus lewat dashboard Midtrans/admin.
            // Order COD berstatus 'ordered' boleh dibatalkan pembeli sebelum diproses.
            if ($transaction?->mode === 'midtrans') {
                return 'midtrans_pending';
            }

            $order->load('orderItems');
            $order->restoreStock();
            $order->update(['status' => 'canceled', 'canceled_date' => Carbon::now()]);
            $transaction?->update(['status' => 'declined']);

            return 'canceled';
        });

        return match ($result) {
            'already_canceled', 'canceled' => back()->with('status', 'Pesanan berhasil dibatalkan.'),
            'midtrans_pending' => back()->with('error', 'Pembayaran online masih diproses. Pesanan tidak dapat dibatalkan sampai status pembayaran dikonfirmasi oleh Midtrans.'),
            default => back()->with('error', 'Pesanan tidak dapat dibatalkan pada status ini.'),
        };
    }

    public function editPassword()
    {
        return view('auth.edit-password');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'mobile' => 'required|string|max:15',
            // Password hanya diverifikasi jika user ingin menggantinya
            'current_password' => 'required_with:new_password|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        // Update profil
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;

        // Jika ingin mengubah password
        if ($request->filled('new_password')) {
            // Cek kecocokan kata sandi saat ini
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini salah.']);
            }

            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return back()->with('status', 'Akun berhasil diperbarui.');
    }
}
