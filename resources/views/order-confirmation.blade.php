@extends('layouts.app')

@section('content')
<style>
  /* Gaya polos selaras keranjang/checkout/payment: tanpa card/box, background putih */
  .cart-page { background: #fff; min-height: 60vh; }
  .cart-wrap { max-width: 1200px; margin: 0 auto; padding: 18px 20px 60px; }
  .cart-breadcrumb { font-size: 13px; color: #777; margin-bottom: 18px; text-transform: uppercase; letter-spacing: .3px; }
  .cart-breadcrumb a { color: #111; text-decoration: none; font-weight: 600; }
  .cart-breadcrumb a:hover { text-decoration: underline; }
  .cart-breadcrumb span.current { color: #111; font-weight: 400; }

  .cart-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
  .cart-head h1 { font-size: 28px; font-weight: 800; color: #141414; margin: 0; letter-spacing: -.3px; text-transform: uppercase; }

  .done-card { background: transparent; border: none; border-radius: 0; padding: 32px 20px; text-align: center; box-shadow: none; max-width: 640px; margin: 0 auto 18px; }
  .done-card h3 { font-size: 20px; font-weight: 800; color: #141414; margin: 18px 0 8px; }
  .done-card p { font-size: 13.5px; color: #8a8378; margin: 0; line-height: 1.7; }

  .co-card { background: transparent; border: none; border-radius: 0; padding: 0; margin-bottom: 16px; box-shadow: none; max-width: 640px; margin-left: auto; margin-right: auto; }
  .co-card h3 { font-size: 16px; font-weight: 800; color: #141414; margin: 0 0 14px; text-transform: uppercase; letter-spacing: .3px; padding-bottom: 14px; border-bottom: 1px solid #e0e0e0; }
  .info-rows { font-size: 13.5px; }
  .info-rows .ir { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 9px 0; border-bottom: 1px solid #eee; color: #4A4A4A; }
  .info-rows .ir:last-child { border-bottom: none; }
  .info-rows .ir span:first-child { color: #8a8378; font-weight: 600; font-size: 12.5px; }
  .info-rows .ir strong { color: #141414; }
  .st-badge { background: transparent; color: #8a6100; font-size: 12px; font-weight: 800; padding: 0; border-radius: 0; }
  .alert-soft { background: transparent; border: none; border-top: 1px solid #eee; border-radius: 0; padding: 12px 0; font-size: 12.5px; color: #4A4A4A; line-height: 1.6; margin-top: 14px; }
  .alert-soft ul { margin: 6px 0 0; padding-left: 18px; }
  .alert-soft li { margin-bottom: 3px; }

  .btn-checkout-main { width: 100%; background: #141414; color: #fff; border: none; border-radius: 0; padding: 16px; font-size: 14.5px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; cursor: pointer; margin-top: 14px; display: flex; align-items: center; justify-content: center; gap: 9px; text-decoration: none; transition: .18s; box-sizing: border-box; }
  .btn-checkout-main:hover { background: #000; color: #fff; }
  .btn-shop-again { width: 100%; background: #fff; color: #141414; border: 1px solid #ddd; border-radius: 0; padding: 12px; font-size: 13.5px; font-weight: 700; cursor: pointer; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; box-sizing: border-box; }
  .btn-shop-again:hover { border-color: #141414; background: #fff; }

  @media (max-width: 640px) {
    .cart-head h1 { font-size: 22px; }
    .done-card, .co-card { padding: 22px 0; }
  }

  .cart-page { background: #f2f4f6; min-height: 70vh; }
  .cart-page.pt-90 { padding-top: 90px !important; }
  .cart-wrap { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 16px 18px; align-items: start; width: min(calc(100% - 72px), 1180px); max-width: none; box-sizing: border-box; padding: 0 0 42px; }
  .cart-head, .co-steps { grid-column: 1 / -1; }
  .cart-head { margin: 0; }
  .cart-head h1 { color: #202734; font-size: 20px; letter-spacing: -.3px; text-transform: none; }
  .co-steps { gap: 10px; margin: 0 0 2px; padding: 10px 14px; border: 1px solid #e5e9ee; border-radius: 7px; background: #f8fafc; }
  .co-steps .cs-head { gap: 8px; align-items: center; }
  .co-steps .cs-num { display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; background: #e8edf2; color: #77808b !important; font-size: 10px; }
  .co-steps .cs-title { font-size: 12px; letter-spacing: .1px; text-transform: none; color: #7b8490 !important; }
  .co-steps .cs-item.active .cs-num, .co-steps .cs-item.done .cs-num { background: #d4af37; color: #fff !important; }
  .co-steps .cs-item.active .cs-title, .co-steps .cs-item.done .cs-title { color: #272f38 !important; }
  .co-steps .cs-sub, .co-steps .cs-line { display: none; }
  .done-card, .co-card { max-width: none; width: 100%; box-sizing: border-box; margin: 0; padding: 20px; border: 1px solid #e5e9ee; border-radius: 7px; background: #f8fafc; box-shadow: none; }
  .done-card { display: flex; align-items: flex-start; gap: 14px; text-align: left; }
  .done-card svg { width: 42px; height: 42px; flex: 0 0 42px; }
  .done-card h3 { margin: 1px 0 5px; color: #202734; font-size: 16px; }
  .done-card p { color: #737d88; font-size: 12px; }
  .co-card h3 { color: #202734; font-size: 15px; letter-spacing: 0; text-transform: none; border-color: #e5e9ee; padding-bottom: 11px; margin-bottom: 10px; }
  .info-rows .ir { padding: 8px 0; border-color: #e5e9ee; font-size: 12px; }
  .info-rows .ir span:first-child { flex: 0 0 92px; color: #737d88; font-size: 11px; }
  .info-rows .ir strong { color: #39414b; font-size: 11px; text-align: right; line-height: 1.5; }
  .alert-soft { margin-top: 10px; padding: 10px 0 0; border-color: #e5e9ee; color: #737d88; font-size: 11px; }
  .btn-checkout-main, .btn-shop-again { min-height: 42px; border-radius: 5px; font-size: 12px; letter-spacing: 0; text-transform: none; }
  .btn-checkout-main { background: #d4af37; }
  .btn-checkout-main:hover { background: #bd9824; }
  .conf-left { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
  .conf-item { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; padding: 10px 0; border-bottom: 1px solid #e5e9ee; font-size: 13px; }
  .conf-item:last-child { border-bottom: none; padding-bottom: 2px; }
  .conf-items .conf-item:first-child { padding-top: 2px; }
  .conf-item .nm { color: #202734; font-weight: 600; line-height: 1.45; }
  .conf-item .nm .vr { display: block; color: #737d88; font-size: 12px; font-weight: 400; margin-top: 2px; }
  .conf-item .dt { color: #202734; font-weight: 700; text-align: right; white-space: nowrap; line-height: 1.45; }
  @media (max-width: 560px) { .conf-item .dt { white-space: normal; } }
  @media (max-width: 860px) { .cart-wrap { grid-template-columns: 1fr 300px; } }
  @media (max-width: 700px) {
    .cart-page.pt-90 { padding-top: 72px !important; }
    .cart-wrap { grid-template-columns: 1fr; width: calc(100% - 24px); }
    .done-card, .co-card { padding: 14px; }
  }
</style>

<main class="cart-page pt-90">
  <div class="cart-wrap">
    <div class="cart-head">
      <h1>Konfirmasi Pesanan</h1>
    </div>

    @include('partials.checkout-steps', ['step' => 3, 'sub2' => 'Alamat dan kurir tersimpan', 'sub3' => $isCod ? 'Bayar saat pesanan tiba' : ($order->status === 'pending_payment' ? 'Menunggu pembayaran' : 'Pembayaran dikonfirmasi')])

    <div class="conf-left">
    <div class="done-card">
      <svg width="72" height="72" viewBox="0 0 90 90" fill="none">
        <circle cx="45" cy="45" r="45" fill="#198754"/>
        <path d="M25 46L39 60L65 32" stroke="white" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      @if($isCod)
        <h3>Pesanan COD Berhasil Dibuat</h3>
        <p>Terima kasih telah berbelanja. Siapkan pembayaran saat kurir mengantarkan pesanan Anda.</p>
      @elseif($order->status === 'pending_payment' && $paymentStatusUnverified)
        <h3>Status pembayaran sedang diverifikasi</h3>
        <p>Pesanan sudah diterima. Midtrans belum dapat mengirim status pembayaran ke sistem; silakan muat ulang halaman beberapa saat lagi.</p>
      @elseif($order->status === 'pending_payment')
        <h3>Pesanan Berhasil Dibuat</h3>
        <p>Pesanan Anda sudah kami terima dan sedang menunggu pembayaran. Selesaikan pembayaran melalui Midtrans, status akan diperbarui otomatis setelah pembayaran terkonfirmasi.</p>
      @elseif($order->status === 'canceled')
        <h3>Pesanan Dibatalkan</h3>
        <p>Pesanan ini telah dibatalkan. Hubungi admin bila Anda merasa ada kesalahan.</p>
      @else
        <h3>Konfirmasi Pembayaran Berhasil</h3>
        <p>Terima kasih telah melakukan pembayaran. Pesanan Anda sedang diproses oleh Admin Azzahera Label.</p>
      @endif
    </div>

    <div class="co-card">
      <h3>Barang yang Dipesan</h3>
      <div class="conf-items">
        @foreach($order->orderItems as $item)
          @php $confOpt = $item->options ? json_decode($item->options, true) : []; @endphp
          <div class="conf-item">
            <div class="nm">{{ $item->product->name ?? 'Produk' }} × {{ $item->quantity }}
              @if(!empty($confOpt['color']) || !empty($confOpt['size']))<span class="vr">Variasi: {{ $confOpt['color'] ?? '-' }}{{ !empty($confOpt['size']) ? ' • Ukuran: '.$confOpt['size'] : '' }}</span>@endif
            </div>
            <div class="dt">Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</div>
          </div>
        @endforeach
        <div class="conf-item">
          <div class="nm">Ongkos Kirim</div>
          <div class="dt">Rp{{ number_format($order->shipping_cost, 0, ',', '.') }}</div>
        </div>
      </div>
    </div>
    </div>

    <div class="co-card">
      <h3>Informasi Pesanan</h3>
      <div class="info-rows">
        <div class="ir"><span>Nomor Order</span><strong>#AZZ-{{ str_pad($order->id,5,'0',STR_PAD_LEFT) }}</strong></div>
        <div class="ir"><span>Tanggal</span><strong>{{ $order->created_at->format('d M Y H:i') }}</strong></div>
        <div class="ir"><span>Total Pembayaran</span><strong>Rp{{ number_format($order->total,0,',','.') }}</strong></div>
        <div class="ir"><span>Metode Pembayaran</span><strong>{{ $isCod ? 'COD (bayar saat diterima)' : 'Midtrans' }}</strong></div>
        <div class="ir"><span>Status</span>@if($order->status === 'waiting_verification')<span class="st-badge">Menunggu Verifikasi Admin</span>@elseif($paymentStatusUnverified)<span class="st-badge">Menunggu Verifikasi Midtrans</span>@elseif($order->status === 'pending_payment')<span class="st-badge">Menunggu Pembayaran</span>@elseif($order->status === 'ordered')<span class="st-badge">Pembayaran Berhasil</span>@elseif($order->status === 'processing')<span class="st-badge">Pesanan Diproses</span>@else<span class="st-badge">{{ ucwords(str_replace('_', ' ', $order->status)) }}</span>@endif</div>
      </div>

      @if($paymentStatusUnverified)
        <div class="alert-soft"><strong>Perlu pengaturan akses Midtrans.</strong> Server belum mendapat izin untuk membaca status transaksi.</div>
      @elseif($isCod)
        <div class="alert-soft"><strong>Informasi:</strong><ul><li>Bayarkan total pesanan kepada kurir saat barang diterima.</li><li>Pastikan jumlah pembayaran sesuai total pesanan.</li></ul></div>
      @elseif($order->status === 'pending_payment')
        <div class="alert-soft">Pesanan menunggu pembayaran. Status akan diperbarui otomatis setelah Midtrans mengonfirmasi pembayaran.</div>
      @elseif($order->status === 'canceled')
        <div class="alert-soft">Pesanan ini telah dibatalkan dan tidak akan diproses.</div>
      @else
        <div class="alert-soft">Pembayaran sudah dikonfirmasi dan pesanan sedang diproses.</div>
      @endif

      <a href="{{ route('user.orders') }}" class="btn-checkout-main">Lihat Pesanan Saya</a>
      <a href="{{ route('home.index') }}" class="btn-shop-again">Kembali ke Beranda</a>
    </div>

  </div>
</main>
@endsection
