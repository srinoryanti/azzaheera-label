<?php

namespace App\Console\Commands;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpirePendingOrders extends Command
{
    protected $signature = 'orders:expire-pending
        {--hours=24 : Batalkan order pending_payment yang lebih tua dari jumlah jam ini}';

    protected $description = 'Batalkan order yang tidak dibayar melewati batas waktu dan kembalikan stoknya';

    public function handle()
    {
        $hours = (int) $this->option('hours');
        $expired = 0;

        // Order Midtrans dikecualikan: masa berlaku & status final ditentukan
        // notifikasi Midtrans (expire/deny), bukan command lokal.
        $orders = Order::where('status', 'pending_payment')
            ->where('created_at', '<', Carbon::now()->subHours($hours))
            ->whereDoesntHave('transaction', fn ($q) => $q->where('mode', 'midtrans'))
            ->get();

        foreach ($orders as $order) {
            $cancelled = DB::transaction(function () use ($order) {
                $locked = Order::with('orderItems')->lockForUpdate()->find($order->id);
                if (! $locked || $locked->status !== 'pending_payment') {
                    return false;
                }
                $locked->restoreStock();
                $locked->update([
                    'status' => 'canceled',
                    'canceled_date' => Carbon::now(),
                ]);
                $locked->transaction()->update(['status' => 'declined']);

                return true;
            });
            if ($cancelled) {
                $expired++;
            }
        }

        $this->info("Expired {$expired} pending order(s).");

        return self::SUCCESS;
    }
}
