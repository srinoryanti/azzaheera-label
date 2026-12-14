<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Surfsidemedia\Shoppingcart\Facades\Cart;

class CartController extends Controller
{
    /* ===================== CART ===================== */

    public function index()
    {
        $items = Cart::instance('cart')->content();
        // Produk + varian untuk pemilih warna/ukuran di halaman keranjang
        $productsById = Product::with('colors')
            ->whereIn('id', $items->pluck('id')->all())
            ->get()->keyBy('id');

        return view('cart', compact('items', 'productsById'));
    }

    public function add_items(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:products,id',
            'quantity' => 'required|integer|min:1|max:100',
            'color' => 'nullable|string|max:50',
            'size' => 'nullable|string|max:50',
        ]);

        $options = [];

        // Ambil produk dari DB — harga & nama TIDAK dipercaya dari request (anti price-tampering)
        $product = Product::with('colors')->find($request->id);
        if (! $product) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }
        $price = ($product->sale_price && $product->sale_price < $product->regular_price)
            ? $product->sale_price : $product->regular_price;
        if ($product->quantity < $request->quantity) {
            return back()->with('error', "Stok produk \"{$product->name}\" tidak mencukupi (sisa {$product->quantity}).");
        }
        if ($product && $product->colors->count() > 0) {
            $selected = $product->colors->firstWhere('color', $request->color)
                ?? $product->colors->firstWhere('color', trim((string) $request->color));

            if (! $selected) {
                return back()->with('error', 'Silakan pilih warna produk terlebih dahulu.');
            }

            $options = [
                'color' => $selected->color,
                'color_code' => $selected->color_code,
                'image' => $selected->image,
            ];
        }

        // Jika produk punya varian ukuran, ukuran wajib dipilih dari daftar admin
        if ($product && $product->sizes) {
            $availableSizes = array_filter(array_map('trim', explode(',', $product->sizes)), fn ($v) => $v !== '');
            $selectedSize = trim((string) $request->size);

            if ($selectedSize === '' || ! in_array($selectedSize, $availableSizes, true)) {
                return back()->with('error', 'Silakan pilih ukuran produk terlebih dahulu.');
            }

            $options['size'] = $selectedSize;
        }

        // Cegah akumulasi qty melebihi stok untuk produk+varian yang sama di keranjang.
        $existingQty = Cart::instance('cart')->content()
            ->filter(fn ($it) => (int) $it->id === (int) $product->id
                && ($it->options->color ?? null) === ($options['color'] ?? null)
                && ($it->options->size ?? null) === ($options['size'] ?? null))
            ->sum('qty');
        if ($existingQty + (int) $request->quantity > (int) $product->quantity) {
            return back()->with('error', "Stok produk \"{$product->name}\" tidak mencukupi (sisa {$product->quantity}).");
        }

        Cart::instance('cart')->add(
            $product->id,
            $product->name,
            $request->quantity,
            (float) $price,
            $options
        )->associate('App\Models\Product');

        return back()->with('success', 'Produk berhasil dimasukkan ke keranjang.');
    }

    public function increase_quantity($rowId)
    {
        $item = Cart::instance('cart')->get($rowId);
        if (! $item) {
            return back()->with('error', 'Item keranjang tidak ditemukan.');
        }
        // Batasi dengan stok produk agar tidak over-sell
        $product = Product::select('id', 'quantity', 'name')->find($item->id);
        $maxQty = $product ? max(1, (int) $product->quantity) : 100;
        $maxQty = min($maxQty, 100);
        if ($item->qty + 1 > $maxQty) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia ('.$maxQty.').');
        }
        Cart::instance('cart')->update($rowId, $item->qty + 1);

        return back();
    }

    public function decrease_quantity($rowId)
    {
        $item = Cart::instance('cart')->get($rowId);
        if (! $item) {
            return back()->with('error', 'Item keranjang tidak ditemukan.');
        }
        Cart::instance('cart')->update($rowId, max(1, $item->qty - 1));

        return back();
    }

    public function remove_item($rowId)
    {
        Cart::instance('cart')->remove($rowId);

        return back();
    }

    /**
     * Ganti varian warna/ukuran langsung dari halaman keranjang.
     * Item lama dihapus lalu ditambahkan lagi dengan varian baru (qty ikut).
     * Bila varian tujuan sudah ada di keranjang, qty digabung (batas stok).
     */
    public function update_variant(Request $request, $rowId)
    {
        $request->validate([
            'color' => 'nullable|string|max:50',
            'size' => 'nullable|string|max:50',
        ]);

        $cart = Cart::instance('cart');
        $item = $cart->get($rowId);
        if (! $item) {
            return back()->with('error', 'Item keranjang tidak ditemukan.');
        }

        $product = Product::with('colors')->find($item->id);
        if (! $product) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        $options = [];

        if ($product->colors->count() > 0) {
            $selected = $product->colors->firstWhere('color', $request->color)
                ?? $product->colors->firstWhere('color', trim((string) $request->color));
            if (! $selected) {
                return back()->with('error', 'Warna tidak valid.');
            }
            $options = [
                'color' => $selected->color,
                'color_code' => $selected->color_code,
                'image' => $selected->image,
            ];
        }

        if ($product->sizes) {
            $availableSizes = array_filter(array_map('trim', explode(',', $product->sizes)), fn ($v) => $v !== '');
            $selectedSize = trim((string) $request->size);
            if ($selectedSize === '' || ! in_array($selectedSize, $availableSizes, true)) {
                return back()->with('error', 'Ukuran tidak valid.');
            }
            $options['size'] = $selectedSize;
        }

        $qty = max(1, min(100, (int) $item->qty));
        if ($product->quantity < $qty) {
            return back()->with('error', "Stok produk \"{$product->name}\" tidak mencukupi (sisa {$product->quantity}).");
        }

        $price = ($product->sale_price && $product->sale_price < $product->regular_price)
            ? $product->sale_price : $product->regular_price;

        // Apakah varian tujuan sudah ada di baris lain? gabung qty bila ya.
        $existing = $cart->content()->first(function ($it) use ($rowId, $product, $options) {
            if ($it->rowId === $rowId || $it->id != $product->id) {
                return false;
            }

            return ($it->options->color ?? null) === ($options['color'] ?? null)
                && ($it->options->size ?? null) === ($options['size'] ?? null);
        });

        if ($existing) {
            $merged = min(100, $existing->qty + $qty);
            if ($product->quantity < $merged) {
                return back()->with('error', "Stok produk \"{$product->name}\" tidak mencukupi (sisa {$product->quantity}).");
            }
            $cart->remove($rowId);
            $cart->update($existing->rowId, $merged);
        } else {
            $cart->remove($rowId);
            $cart->add(
                $product->id,
                $product->name,
                $qty,
                (float) $price,
                $options
            )->associate('App\Models\Product');
        }

        return back()->with('success', 'Varian produk diperbarui.');
    }

    public function clear_cart()
    {
        Cart::instance('cart')->destroy();
        Session::forget('checkout');

        return back();
    }

    /* ===================== CHECKOUT STEP 1 ===================== */

    public function checkout()
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Cart::instance('cart')->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $addresses = Address::where('user_id', Auth::id())
            ->orderByDesc('isdefault')->orderByDesc('updated_at')->get();
        $address = $addresses->first();

        return view('checkout', compact('address', 'addresses'));
    }

    /* ===================== SIMPAN WILAYAH ALAMAT (sekali pilih) ===================== */

    public function saveAddressRegion(Request $request)
    {
        $request->validate([
            'address_choice' => 'required|integer|exists:addresses,id',
            'province_code' => ['required', 'regex:/^\d{2}$/'], 'province_name' => 'required|string|max:100',
            'regency_code' => ['required', 'regex:/^\d{2}\.\d{2}$/'], 'regency_name' => 'required|string|max:150',
            'district_code' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}$/'], 'district_name' => 'required|string|max:150',
            'village_code' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/'], 'village_name' => 'required|string|max:150',
        ]);

        $address = Address::where('user_id', Auth::id())->findOrFail((int) $request->address_choice);
        $address->update([
            'state' => $request->province_name,
            'city' => $request->regency_name,
            'locality' => $request->district_name.', '.$request->village_name,
            'province_code' => $request->province_code,
            'regency_code' => $request->regency_code,
            'district_code' => $request->district_code,
            'village_code' => $request->village_code,
            'village_name' => $request->village_name,
        ]);

        return response()->json(['success' => true]);
    }

    /* ===================== PLACE ORDER ===================== */

    public function place_an_order(Request $request)
    {
        // Prefer the selected radio in the request; it remains authoritative even if the checkout JS is stale.
        if ($request->filled('payment_method_choice')) {
            $request->merge(['payment_method' => $request->input('payment_method_choice')]);
        }
        $request->validate([
            'shipping_quote' => 'required|string', 'address_choice' => 'required|string',
            'payment_method' => 'required|in:midtrans,cod',
            'province_code' => ['required', 'regex:/^\d{2}$/'], 'province_name' => 'required|string|max:100',
            'regency_code' => ['required', 'regex:/^\d{2}\.\d{2}$/'], 'regency_name' => 'required|string|max:150',
            'district_code' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}$/'], 'district_name' => 'required|string|max:150',
            'village_code' => ['required', 'regex:/^\d{2}\.\d{2}\.\d{2}\.\d{4}$/'], 'village_name' => 'required|string|max:150',
        ]);
        $isNewAddress = $request->address_choice === 'new';
        if ($isNewAddress) {
            $request->validate([
                'name' => 'required|string|max:255', 'phone' => 'required|string|max:15',
                'address' => 'required|string|max:500', 'landmark' => 'nullable|string|max:255',
                'set_default' => 'nullable|boolean',
            ]);
        } else {
            $request->validate(['address_choice' => 'required|integer|exists:addresses,id']);
        }
        [$encodedQuote, $signature] = array_pad(explode('.', $request->shipping_quote, 2), 2, '');
        $quoteJson = base64_decode($encodedQuote, true);
        if (! $quoteJson || ! hash_equals(hash_hmac('sha256', $quoteJson, config('app.key')), $signature)) {
            return back()->withInput()->with('error', 'Tarif pengiriman tidak valid. Silakan cek ongkir kembali.');
        }
        $shipping = json_decode($quoteJson, true);
        if (! is_array($shipping) || empty($shipping['cost']) || ! isset($shipping['courier'], $shipping['service'], $shipping['destination'])) {
            return back()->withInput()->with('error', 'Layanan pengiriman tidak valid.');
        }
        foreach (['province_code', 'province_name', 'regency_code', 'regency_name', 'district_code', 'district_name', 'village_code', 'village_name'] as $regionField) {
            if (($request->input($regionField) ?? '') !== ($shipping['destination'][$regionField] ?? null)) {
                return back()->withInput()->with('error', 'Alamat wilayah berubah. Pilih kembali wilayah dan layanan kurir.');
            }
        }
        if (empty($shipping['destination']['zip_code'])) {
            return back()->withInput()->with('error', 'Alamat berubah. Pilih kembali alamat tujuan dan tarif pengirimannya.');
        }
        $cartFingerprint = hash('sha256', Cart::instance('cart')->content()
            ->map(fn ($item) => $item->id.':'.$item->qty.':'.$item->price.':'.($item->options->color ?? '').':'.($item->options->size ?? ''))->sort()->implode('|'));
        if (($shipping['user_id'] ?? null) !== Auth::id() || ! hash_equals($cartFingerprint, $shipping['cart'] ?? '') || ($shipping['expires'] ?? 0) < now()->timestamp) {
            return back()->withInput()->with('error', 'Tarif ongkir sudah kedaluwarsa atau keranjang berubah. Silakan hitung ongkir kembali.');
        }
        $paymentMethod = $request->input('payment_method');
        if ($paymentMethod === 'midtrans' && ! config('services.midtrans.server_key')) {
            return back()->withInput()->with('error', 'Pembayaran belum aktif. Admin perlu mengisi kredensial Midtrans pada file .env.');
        }
        $user_id = Auth::id();

        $destination = $shipping['destination'];
        if ($isNewAddress) {
            if ($request->boolean('set_default')) {
                Address::where('user_id', $user_id)->update(['isdefault' => false]);
            }
            $address = Address::create([
                'user_id' => $user_id, 'name' => $request->name, 'phone' => $request->phone,
                'zip' => $destination['zip_code'], 'state' => $destination['province_name'],
                'city' => $destination['regency_name'], 'address' => $request->address,
                'locality' => $destination['district_name'].', '.$destination['village_name'],
                'landmark' => $request->landmark, 'country' => 'Indonesia',
                'isdefault' => $request->boolean('set_default'),
                'province_code' => $destination['province_code'], 'regency_code' => $destination['regency_code'],
                'district_code' => $destination['district_code'], 'village_code' => $destination['village_code'],
                'village_name' => $destination['village_name'],
            ]);
        } else {
            $address = Address::where('user_id', $user_id)->findOrFail((int) $request->address_choice);
            if ($address->province_code && $address->regency_code && $address->district_code && $address->village_code) {
                foreach (['province_code', 'regency_code', 'district_code', 'village_code'] as $regionCode) {
                    if ((string) $address->{$regionCode} !== (string) $destination[$regionCode]) {
                        return back()->withInput()->with('error', 'Wilayah pada alamat pilihan tidak cocok. Pilih alamat kembali.');
                    }
                }
            } else {
                // Legacy addresses have no Wilayah.id codes. The user selected this
                // region in the cascading selectors, so backfill that verified choice.
                $address->update([
                    'state' => $destination['province_name'],
                    'city' => $destination['regency_name'],
                    'locality' => $destination['district_name'].', '.$destination['village_name'],
                    'zip' => $destination['zip_code'],
                    'province_code' => $destination['province_code'], 'regency_code' => $destination['regency_code'],
                    'district_code' => $destination['district_code'], 'village_code' => $destination['village_code'],
                    'village_name' => $destination['village_name'],
                ]);
            }
        }

        if (Cart::instance('cart')->count() == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kosong, tidak bisa membuat pesanan.');
        }

        /* === CEK KETERSEDIAAN STOK (sebelum order dibuat) === */
        $cartItems = Cart::instance('cart')->content();
        $productsById = Product::whereIn('id', $cartItems->pluck('id')->all())->get()->keyBy('id');
        foreach ($cartItems as $item) {
            $product = $productsById->get($item->id);
            if (! $product) {
                return redirect()->route('cart.index')->with('error', 'Ada produk di keranjang yang sudah tidak tersedia.');
            }
            if ($product->quantity < $item->qty) {
                return redirect()->route('cart.index')->with('error', "Stok produk \"{$product->name}\" tidak mencukupi (sisa {$product->quantity}).");
            }
        }

        /* === HITUNG TOTAL === */
        $this->setAmountforCheckout();
        $checkout = Session::get('checkout');
        $checkout['shipping_cost'] = (int) $shipping['cost'];
        $checkout['total'] += $checkout['shipping_cost'];

        try {
            $order = DB::transaction(function () use ($user_id, $address, $checkout, $shipping, $paymentMethod) {
                /* === SIMPAN ORDER === */
                $order = Order::create([
                    'user_id' => $user_id,
                    'subtotal' => $checkout['subtotal'],
                    'discount' => $checkout['discount'],
                    'tax' => $checkout['tax'],
                    'total' => $checkout['total'],
                    'shipping_cost' => $checkout['shipping_cost'],
                    'shipping_courier' => $shipping['courier_name'] ?? $shipping['courier'],
                    'shipping_service' => $shipping['service'],
                    'shipping_etd' => $shipping['etd'] ?? null,
                    'name' => $address->name,
                    'phone' => $address->phone,
                    'locality' => $address->locality,
                    'address' => $address->address,
                    'city' => $address->city,
                    'state' => $address->state,
                    'country' => $address->country,
                    'landmark' => $address->landmark,
                    'zip' => $address->zip,
                    'status' => $paymentMethod === 'cod' ? 'ordered' : 'pending_payment',
                ]);

                /* === SIMPAN ORDER ITEM === */
                foreach (Cart::instance('cart')->content() as $item) {
                    $itemOptions = null;
                    $color = $item->options->color ?? null;
                    $colorImage = $item->options->image ?? null;
                    $size = $item->options->size ?? null;
                    if ($color || $colorImage || $size) {
                        $itemOptions = json_encode([
                            'color' => $color,
                            'image' => $colorImage,
                            'size' => $size,
                        ]);
                    }

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item->id,
                        'price' => $item->price,
                        'quantity' => $item->qty,
                        'options' => $itemOptions,
                    ]);
                }

                /* === TRANSAKSI TRANSFER === */
                Transaction::create([
                    'user_id' => $user_id,
                    'order_id' => $order->id,
                    'mode' => $paymentMethod === 'cod' ? 'cod' : 'transfer',
                    'status' => 'pending',
                ]);

                /* === KURANGI STOK PRODUK (langsung saat dibeli) === */
                $order->load('orderItems');
                $order->deductStock();

                return $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        $serverKey = config('services.midtrans.server_key');
        if ($paymentMethod === 'midtrans' && $serverKey) {
            $base = config('services.midtrans.production') ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
            $response = Http::withBasicAuth($serverKey, '')->post($base.'/snap/v1/transactions', [
                'transaction_details' => ['order_id' => 'AZZ-'.$order->id, 'gross_amount' => (int) round($order->total)],
                // Keep regular channels while excluding Alfamart, Indomaret, Akulaku and Kredivo.
                'enabled_payments' => [
                    'credit_card', 'cimb_clicks', 'bca_klikbca', 'bca_klikpay', 'bri_epay',
                    'echannel', 'permata_va', 'bca_va', 'bni_va', 'bri_va', 'cimb_va', 'other_va',
                    'gopay', 'danamon_online', 'shopeepay', 'uob_ezpay', 'other_qris',
                    'dana', 'ovo', 'danamon_va', 'bsi_va', 'seabank_va', 'saqu_va',
                ],
                'customer_details' => ['first_name' => $order->name, 'email' => Auth::user()->email, 'phone' => $order->phone],
                'item_details' => array_merge($order->orderItems->map(fn ($item) => ['id' => (string) $item->product_id, 'price' => (int) round($item->price), 'quantity' => $item->quantity, 'name' => substr($item->product->name ?? 'Produk', 0, 50)])->all(), [['id' => 'SHIPPING', 'price' => (int) $order->shipping_cost, 'quantity' => 1, 'name' => 'Ongkos kirim']]),
                'callbacks' => ['finish' => route('cart.order.confirmation', $order->id)],
            ]);
            if (! $response->successful()) {
                $order->restoreStock();
                $order->delete();

                return back()->withInput()->with('error', 'Gateway pembayaran belum dapat dihubungi. Silakan coba kembali.');
            }
            $order->update(['payment_token' => $response->json('token'), 'payment_redirect_url' => $response->json('redirect_url')]);
            $order->transaction()->update(['mode' => 'midtrans']);
        }

        Cart::instance('cart')->destroy();
        Session::forget('checkout');
        Session::put('order_id', $order->id);

        return $paymentMethod === 'cod'
            ? redirect()->route('cart.order.confirmation', $order->id)
            : redirect()->route('checkout.payment');
    }

    /* ===================== STEP 2: PAYMENT INFO ===================== */

    public function payment()
    {
        if (! Session::has('order_id')) {
            return redirect()->route('cart.index');
        }

        $order = Order::with('orderItems.product:id,name,image')
            ->select('*')
            ->findOrFail(Session::get('order_id'));

        if ($order->user_id !== Auth::id()) {
            Session::forget('order_id');

            return redirect()->route('cart.index');
        }

        if ($order->transaction()->where('mode', 'cod')->exists()) {
            return redirect()->route('cart.order.confirmation', $order->id);
        }

        return view('payment', compact('order'));
    }

    /* Customer menekan "Konfirmasi via WhatsApp" = bukti transfer terkirim, lalu lanjut ke tahap berikutnya */
    public function confirmPaymentProof()
    {
        if (! Session::has('order_id')) {
            return redirect()->route('cart.index');
        }

        $order = Order::findOrFail(Session::get('order_id'));

        if ($order->user_id !== Auth::id()) {
            Session::forget('order_id');

            return redirect()->route('cart.index');
        }

        if ($order->status === 'pending_payment') {
            $order->update(['status' => 'waiting_verification']);
        }

        Session::forget('order_id');

        return redirect()->route('cart.order.confirmation', $order->id);
    }

    /* ===================== HELPER ===================== */

    public function setAmountforCheckout()
    {
        $subtotal = 0;

        foreach (Cart::instance('cart')->content() as $item) {
            $subtotal += $item->price * $item->qty;
        }

        Session::put('checkout', [
            'subtotal' => $subtotal,
            'discount' => 0,
            'tax' => 0,
            'total' => $subtotal,
        ]);
    }

    public function orderConfirmation(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }
        $order->loadMissing('transaction');
        $paymentStatusVerified = $this->syncPendingMidtransOrder($order);
        $order->refresh()->loadMissing('transaction');
        $isCod = $order->transaction?->mode === 'cod';
        $paymentStatusUnverified = ! $paymentStatusVerified && $order->status === 'pending_payment' && $order->transaction?->mode === 'midtrans';

        return view('order-confirmation', compact('order', 'isCod', 'paymentStatusUnverified'));
    }

    /** Reconcile a just-returned Midtrans order in case its notification is delayed. */
    private function syncPendingMidtransOrder(Order $order): bool
    {
        if ($order->status !== 'pending_payment' || $order->transaction?->mode !== 'midtrans') {
            return true;
        }

        $serverKey = config('services.midtrans.server_key');
        if (! $serverKey) {
            return false;
        }

        $base = config('services.midtrans.production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';

        try {
            $response = Http::timeout(5)
                ->withBasicAuth($serverKey, '')
                ->acceptJson()
                ->get($base.'/v2/AZZ-'.$order->id.'/status');
        } catch (\Throwable $exception) {
            Log::warning('Midtrans status check failed.', ['order_id' => $order->id, 'exception' => get_class($exception)]);

            return false; // The normal Midtrans notification can still update the order later.
        }

        if (! $response->successful()) {
            Log::warning('Midtrans status check was rejected.', ['order_id' => $order->id, 'http_status' => $response->status()]);

            return false;
        }

        $status = $response->json();
        if (($status['order_id'] ?? null) !== 'AZZ-'.$order->id
            || (int) round((float) ($status['gross_amount'] ?? 0)) !== (int) round((float) $order->total)) {
            return false;
        }

        if (in_array($status['transaction_status'] ?? '', ['capture', 'settlement'], true)
            && in_array($status['fraud_status'] ?? 'accept', ['accept', null], true)) {
            $order->update(['status' => 'ordered']);
            $order->transaction()->update(['status' => 'approved']);

            return true;
        } elseif (in_array($status['transaction_status'] ?? '', ['deny', 'cancel', 'expire'], true)) {
            DB::transaction(function () use ($order) {
                $order->refresh();
                if ($order->status !== 'pending_payment') {
                    return;
                }
                $order->update(['status' => 'canceled', 'canceled_date' => now()]);
                $order->transaction()->update(['status' => 'declined']);
                $order->load('orderItems');
                $order->restoreStock();
            });

            return true;
        }

        return in_array($status['transaction_status'] ?? '', ['pending', 'authorize'], true);
    }

    public function midtransNotification(Request $request)
    {
        $data = $request->all();
        $expected = hash('sha512', ($data['order_id'] ?? '').($data['status_code'] ?? '').($data['gross_amount'] ?? '').config('services.midtrans.signature_key'));
        abort_unless(isset($data['signature_key']) && hash_equals($expected, $data['signature_key']), 403);
        abort_unless(preg_match('/^AZZ-(\d+)$/', (string) ($data['order_id'] ?? ''), $match) === 1, 422);
        $id = (int) $match[1];
        $order = Order::findOrFail($id);
        abort_unless((int) round($order->total) === (int) round((float) ($data['gross_amount'] ?? 0)), 422);
        $status = $data['transaction_status'] ?? '';
        if (($order->status !== 'pending_payment' && $order->status !== 'ordered') || ($data['status_code'] ?? '') !== '200') {
            return response()->json(['success' => true]);
        }
        if (in_array($status, ['capture', 'settlement'], true) && ($data['fraud_status'] ?? 'accept') === 'accept') {
            $order->update(['status' => 'ordered']);
            $order->transaction()->update(['status' => 'approved']);
        } elseif (in_array($status, ['deny', 'cancel', 'expire'], true)) {
            $order->update(['status' => 'canceled', 'canceled_date' => now()]);
            $order->transaction()->update(['status' => 'declined']);
            DB::transaction(fn () => $order->restoreStock());
        }

        return response()->json(['success' => true]);
    }
}
