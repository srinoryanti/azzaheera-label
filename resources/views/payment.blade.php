@extends('layouts.app')
@section('content')
<style>
  /* Gaya polos selaras keranjang/checkout: tanpa card/box, background putih */
  .cart-page { background: #fff; min-height: 60vh; }
  .cart-wrap { max-width: 1200px; margin: 0 auto; padding: 18px 20px 60px; }
  .cart-breadcrumb { font-size: 13px; color: #777; margin-bottom: 18px; text-transform: uppercase; letter-spacing: .3px; }
  .cart-breadcrumb a { color: #111; text-decoration: none; font-weight: 600; }
  .cart-breadcrumb a:hover { text-decoration: underline; }
  .cart-breadcrumb span.current { color: #111; font-weight: 400; }

  .cart-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; }
  .cart-head h1 { font-size: 28px; font-weight: 800; color: #141414; margin: 0; letter-spacing: -.3px; text-transform: uppercase; }
  .cart-head h1 small { font-size: 15px; font-weight: 600; color: #8a8378; }

  .cart-grid { display: grid; grid-template-columns: 1fr 340px; gap: 48px; align-items: start; }
  @media (max-width: 992px) { .cart-grid { grid-template-columns: 1fr; gap: 32px; } }

  .co-card { background: transparent; border: none; border-radius: 0; padding: 0; margin-bottom: 32px; box-shadow: none; }
  .co-card > h3 { font-size: 16px; font-weight: 800; color: #141414; margin: 0 0 14px; text-transform: uppercase; letter-spacing: .3px; padding-bottom: 14px; border-bottom: 1px solid #e0e0e0; }

  .pay-hero { text-align: center; padding: 6px 0 2px; }
  .pay-hero h3 { font-size: 19px; font-weight: 800; color: #141414; margin: 14px 0 6px; padding: 0; border: none; text-transform: none; letter-spacing: 0; }
  .pay-hero p { font-size: 13.5px; color: #8a8378; margin: 0; }

  .co-item { display: flex; gap: 14px; padding: 13px 0; border-bottom: 1px solid #eee; }
  .co-item:last-child { border-bottom: none; }
  .co-item .nm { font-size: 13.5px; font-weight: 700; color: #141414; margin: 0 0 5px; line-height: 1.4; }
  .co-item .vr { display: inline-block; font-size: 12px; font-weight: 400; color: #555; background: transparent; border: none; padding: 0; border-radius: 0; margin-bottom: 5px; }
  .co-item .qt { font-size: 12px; color: #8a8378; }
  .co-item .lt { margin-left: auto; font-size: 13.5px; font-weight: 800; color: #141414; white-space: nowrap; }

  .info-rows { font-size: 13.5px; }
  .info-rows .ir { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 9px 0; border-bottom: 1px solid #eee; color: #4A4A4A; }
  .info-rows .ir:last-child { border-bottom: none; }
  .info-rows .ir span:first-child { color: #8a8378; font-weight: 600; font-size: 12.5px; }
  .info-rows .ir strong { color: #141414; }
  .st-badge { background: transparent; color: #8a6100; font-size: 12px; font-weight: 800; padding: 0; border-radius: 0; }
  .link-salin { margin-left: 8px; font-size: 12px; font-weight: 700; color: #141414; text-decoration: underline; }
  .link-salin:hover { color: #000; }

  .summary-card { background: transparent; border: 1px solid #141414; border-radius: 0; padding: 28px; box-shadow: none; position: static; }
  .summary-card h3 { font-size: 17px; font-weight: 800; margin: 0 0 16px; color: #141414; text-transform: uppercase; letter-spacing: .4px; }
  .summary-row { display: flex; justify-content: space-between; align-items: center; font-size: 13.5px; padding: 8px 0; color: #4A4A4A; }
  .summary-row.total { border-top: 1px solid #eee; margin-top: 10px; padding-top: 15px; }
  .summary-row.total strong { font-size: 22px; font-weight: 800; color: #141414; }
  .alert-soft { background: transparent; border: none; border-top: 1px solid #eee; border-radius: 0; padding: 12px 0; font-size: 12.5px; color: #4A4A4A; line-height: 1.6; margin-top: 14px; }

  .btn-checkout-main { width: 100%; background: #141414; color: #fff; border: none; border-radius: 0; padding: 16px; font-size: 14.5px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; cursor: pointer; margin-top: 14px; display: flex; align-items: center; justify-content: center; gap: 9px; text-decoration: none; transition: .18s; box-sizing: border-box; }
  .btn-checkout-main:hover { background: #000; color: #fff; }
  .btn-wa-main { width: 100%; background: #25D366; color: #fff; border: none; border-radius: 0; padding: 13px; font-size: 13.5px; font-weight: 800; cursor: pointer; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 9px; text-decoration: none; transition: .18s; box-sizing: border-box; }
  .btn-wa-main:hover { filter: brightness(.95); color: #fff; }
  .btn-shop-again { width: 100%; background: #fff; color: #141414; border: 1px solid #ddd; border-radius: 0; padding: 12px; font-size: 13.5px; font-weight: 700; cursor: pointer; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; box-sizing: border-box; }
  .btn-shop-again:hover { border-color: #141414; background: #fff; }

  @media (max-width: 640px) {
    .cart-head h1 { font-size: 22px; }
    .co-card { padding: 0; }
    .summary-card { position: static; }
  }

  /* Payment follows the same compact panels and spacing as the cart and checkout. */
  .cart-page { background: #f2f4f6; min-height: 70vh; }
  .cart-page.pt-90 { padding-top: 90px !important; }
  .cart-wrap { width: min(calc(100% - 72px), 1180px); max-width: none; box-sizing: border-box; padding: 0 0 42px; }
  .cart-head { margin-bottom: 10px; }
  .cart-head h1 { font-size: 20px; letter-spacing: -.3px; text-transform: none; color: #202734; }
  .cart-grid { display: grid; grid-template-columns: minmax(0, 1fr) 304px; gap: 18px; align-items: start; }
  .co-card, .summary-card { background: #f8fafc; border: 1px solid #e5e9ee; border-radius: 7px; padding: 17px; margin-bottom: 12px; box-shadow: none; }
  .co-card > h3, .summary-card h3 { color: #202734; font-size: 16px; font-weight: 700; letter-spacing: 0; text-transform: none; border-bottom: 1px solid #e5e9ee; padding-bottom: 11px; margin-bottom: 13px; }
  .pay-hero { text-align: left; display: flex; align-items: center; gap: 14px; padding: 0; }
  .payment-icon { display: grid; place-items: center; width: 38px; height: 38px; flex: 0 0 38px; border-radius: 50%; background: #f7efcf; color: #9c7c16; font-size: 19px; font-weight: 800; }
  .payment-eyebrow { display: block; margin-bottom: 4px; color: #9c7c16; font-size: 9px; font-weight: 750; letter-spacing: .7px; }
  .pay-hero h3 { margin: 0 0 4px; color: #202734; font-size: 15px; text-align: left; }
  .pay-hero p { color: #737d88; font-size: 12px; text-align: left; }
  .co-item { gap: 10px; padding: 11px 0; border-color: #e5e9ee; }
  .co-item .product-thumb { width: 52px; height: 58px; flex: 0 0 52px; border-radius: 5px; object-fit: cover; background: #eef1f4; }
  .co-item .nm { color: #343a43; font-size: 12px; }
  .co-item .lt { color: #303946; font-size: 12px; }
  .summary-card { position: sticky; top: 20px; }
  .summary-card h3 { margin-bottom: 7px; }
  .summary-row { padding: 9px 0; color: #646b73; font-size: 12px; }
  .summary-row.total { border-color: #e5e9ee; }
  .summary-row.total strong { color: #303946; font-size: 19px; }
  .info-rows .ir { padding: 8px 0; border-color: #e5e9ee; font-size: 12px; }
  .info-rows .ir span:first-child { flex: 0 0 82px; color: #737d88; font-size: 11px; }
  .info-rows .ir strong { max-width: calc(100% - 90px); color: #39414b; font-size: 11px; font-weight: 600; text-align: right; line-height: 1.5; }
  .btn-checkout-main, .btn-wa-main { min-height: 44px; border-radius: 5px; font-size: 12px; letter-spacing: 0; text-transform: none; }
  .btn-checkout-main { background: #d4af37; }
  .btn-checkout-main:hover { background: #bd9824; }
  .btn-shop-again { border-radius: 5px; }
  .alert-soft { padding: 10px 0 0; margin-top: 10px; border-color: #e5e9ee; color: #737d88; font-size: 11px; }
  .payment-security-note { margin: 9px 2px 0; color: #7b8490; font-size: 10px; line-height: 1.5; text-align: center; }
  .co-steps { gap: 10px; margin: 0 0 15px; padding: 10px 14px; border: 1px solid #e5e9ee; border-radius: 7px; background: #f8fafc; }
  .co-steps .cs-head { gap: 8px; align-items: center; }
  .co-steps .cs-num { display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; background: #e8edf2; color: #77808b !important; font-size: 10px; }
  .co-steps .cs-title { font-size: 12px; letter-spacing: .1px; text-transform: none; color: #7b8490 !important; }
  .co-steps .cs-item.active .cs-num, .co-steps .cs-item.done .cs-num { background: #d4af37; color: #fff !important; }
  .co-steps .cs-item.active .cs-title, .co-steps .cs-item.done .cs-title { color: #272f38 !important; }
  .co-steps .cs-sub, .co-steps .cs-line { display: none; }
  @media (min-width: 701px) and (max-width: 1100px) { .cart-grid { grid-template-columns: minmax(0, 1fr) 290px; gap: 14px; } }
  @media (max-width: 700px) {
    .cart-page.pt-90 { padding-top: 72px !important; }
    .cart-wrap { width: calc(100% - 24px); padding: 18px 0 36px; }
    .cart-grid { grid-template-columns: 1fr; gap: 0; }
    .co-card, .summary-card { padding: 14px; }
    .summary-card { position: static; }
  }
</style>

<main class="cart-page pt-90">
  <div class="cart-wrap">
    <div class="cart-head">
      <h1>Pembayaran</h1>
    </div>

    @include('partials.checkout-steps', ['step' => 3, 'sub2' => 'Alamat & kurir tersimpan', 'sub3' => 'Selesaikan pembayaran'])

    <div class="cart-grid">
      <div>
        <div class="co-card">
          <div class="pay-hero">
            <span class="payment-icon" aria-hidden="true">✓</span>
            <div>
              <span class="payment-eyebrow">PESANAN #AZZ-{{ str_pad($order->id,5,'0',STR_PAD_LEFT) }}</span>
              <h3>{{ $order->payment_redirect_url ? 'Selesaikan pembayaran' : 'Pesanan dibuat' }}</h3>
              <p>{{ $order->payment_redirect_url ? 'Pembayaran diproses dengan aman melalui Midtrans.' : 'Link pembayaran belum tersedia. Silakan hubungi admin untuk bantuan.' }}</p>
            </div>
          </div>
        </div>

        <div class="co-card">
          <h3>Barang yang dipesan</h3>
          @foreach($order->orderItems as $item)
            @php $payOpt = $item->options ? json_decode($item->options, true) : []; @endphp
            <div class="co-item">
              <img class="product-thumb" src="{{ $item->product?->image ? asset('storage/products/'.$item->product->image) : asset('images/no-image.svg') }}" alt="{{ $item->product->name ?? 'Produk' }}" onerror="this.src='{{ asset('images/no-image.svg') }}'">
              <div style="min-width:0;">
                <p class="nm">{{ $item->product->name ?? 'Produk' }}</p>
                @if(!empty($payOpt['color']) || !empty($payOpt['size']))
                  <span class="vr">Variasi: {{ $payOpt['color'] ?? '-' }}{{ !empty($payOpt['size']) ? ' • Ukuran: ' . $payOpt['size'] : '' }}</span><br>
                @endif
                <span class="qt">Jumlah: {{ $item->quantity }} pcs</span>
              </div>
              <div class="lt">Rp{{ number_format($item->price * $item->quantity,0,',','.') }}</div>
            </div>
          @endforeach
        </div>

        <div class="co-card">
          <h3>Alamat dan pengiriman</h3>
          <div class="info-rows">
            <div class="ir"><span>Penerima</span><strong>{{ $order->name }} · {{ $order->phone }}</strong></div>
            <div class="ir"><span>Alamat</span><strong>{{ $order->address }}, {{ $order->locality }}, {{ $order->city }}, {{ $order->state }} {{ $order->zip }}</strong></div>
            <div class="ir"><span>Kurir</span><strong>{{ $order->shipping_courier }} {{ $order->shipping_service }}</strong></div>
            <div class="ir"><span>Estimasi</span><strong>{{ $order->shipping_etd ?: '-' }} hari</strong></div>
            <div class="ir"><span>Ongkos Kirim</span><strong>Rp{{ number_format($order->shipping_cost,0,',','.') }}</strong></div>
          </div>
        </div>
      </div>

      <div>
        <div class="summary-card">
          <h3>Informasi Pesanan</h3>
          <div class="summary-row"><span>Nomor Pesanan</span><b>#AZZ-{{ str_pad($order->id,5,'0',STR_PAD_LEFT) }}</b></div>
          <div class="summary-row"><span>Tanggal</span><b>{{ optional($order->created_at)->format('d M Y H:i') ?? '-' }}</b></div>
          <div class="summary-row"><span>Status</span><span class="st-badge">{{ $order->status === 'pending_payment' ? 'Menunggu pembayaran' : ucwords(str_replace('_', ' ', $order->status)) }}</span></div>
          <div class="summary-row"><span>Subtotal</span><span>Rp{{ number_format($order->subtotal,0,',','.') }}</span></div>
          <div class="summary-row"><span>Ongkir</span><span>Rp{{ number_format($order->shipping_cost,0,',','.') }}</span></div>
          <div class="summary-row total"><span>Total bayar</span><strong>Rp{{ number_format($order->total,0,',','.') }}</strong></div>

          @if($order->payment_redirect_url)
            <a class="btn-checkout-main" href="{{ $order->payment_redirect_url }}">Bayar dengan Midtrans</a>
            <p class="payment-security-note">Pilih metode pembayaran online di halaman Midtrans yang aman.</p>
          @else
            <div class="alert-soft">Link pembayaran tidak tersedia. Hubungi admin untuk bantuan.</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</main>
@endsection
