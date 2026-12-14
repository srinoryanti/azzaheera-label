@extends('layouts.app')

@section('content')
<style>
  /* Samakan dengan halaman Produk Favorit */
  .cart-page { background: #fff; min-height: 60vh; padding-top: 165px !important; padding-bottom: 45px; }
  .cart-wrap { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

  .cart-title { margin-bottom: 28px; color: #171717; font-size: 28px; font-weight: 700; text-align: center; text-transform: none; letter-spacing: 0; }
  .cart-title::after { content: ""; display: block; width: 50px; height: 3px; margin: 10px auto 0; background: #D4AF37; }

  .cart-grid { display: grid; grid-template-columns: 1fr 340px; gap: 48px; align-items: start; }
  @media (max-width: 992px) { .cart-grid { grid-template-columns: 1fr; gap: 32px; } }

  .cart-table-head, .cart-row { display: grid; grid-template-columns: 110px minmax(0,1fr) 150px 120px 120px; gap: 16px; align-items: start; }
  .row-meta { display: contents; }
  .cart-table-head { font-size: 13px; font-weight: 600; color: #141414; text-transform: uppercase; letter-spacing: .3px; padding-bottom: 14px; border-bottom: 1px solid #e0e0e0; white-space: nowrap; }
  .cart-row { padding: 26px 0; border-bottom: 1px solid #eee; }

  .prod-img { width: 110px; aspect-ratio: 4/5; object-fit: cover; border-radius: 10px; background: #f5f5f5; display: block; }
  .detail-name { font-size: 15.5px; font-weight: 700; color: #141414; margin: 0 0 6px; line-height: 1.4; }
  .pick-line { font-size: 12.5px; color: #4A4A4A; margin: 0 0 4px; }
  .pick-line em { color: #b8860b; font-style: italic; }
  .pick-label { font-size: 12px; font-weight: 700; color: #777; margin: 14px 0 8px; letter-spacing: .3px; }
  .pick-form { margin: 0; }
  .color-dots { display: flex; gap: 10px; flex-wrap: wrap; }
  .color-dot { width: 30px; height: 30px; border-radius: 50%; border: 1px solid #d5d5d5; cursor: pointer; padding: 0; }
  .color-dot.active { outline: 2px solid #141414; outline-offset: 2px; }
  .size-row { display: flex; gap: 8px; flex-wrap: wrap; }
  .size-mini { min-width: 42px; height: 38px; padding: 0 12px; border: 1px solid #ddd; background: #fff; border-radius: 6px; font-size: 13px; font-weight: 700; color: #141414; cursor: pointer; }
  .size-mini.active { background: #C9A227; border-color: #C9A227; color: #141414; }

  .cell-harga { font-size: 15.5px; font-weight: 600; color: #555; padding-top: 2px; white-space: nowrap; }
  .qty-stepper { display: inline-flex; align-items: stretch; border: 1px solid #ddd; background: #fff; }
  .qty-stepper form { margin: 0; display: flex; }
  .qty-stepper button { width: 36px; height: 40px; border: none; background: #fff; font-size: 17px; color: #111; cursor: pointer; line-height: 1; }
  .qty-stepper button:hover { background: #f5f5f5; }
  .qty-stepper button:disabled { opacity: .3; cursor: not-allowed; }
  .qty-stepper input { width: 38px; border: none; border-left: 1px solid #eee; border-right: 1px solid #eee; text-align: center; font-weight: 600; font-size: 14px; color: #111; outline: none; background: transparent; }
  .cell-sub { display: flex; align-items: flex-start; gap: 8px; padding-top: 2px; }
  .cell-sub .val { font-size: 17px; font-weight: 800; color: #141414; white-space: nowrap; }
  .remove-x { background: none; border: none; font-size: 17px; color: #999; cursor: pointer; padding: 0 2px; line-height: 1.4; }
  .remove-x:hover { color: #b02a37; }

  .btn-gray { display: inline-block; background: #6c757d; color: #fff; border: 1px solid #6c757d; padding: 15px 24px; font-size: 13.5px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase; cursor: pointer; text-decoration: none; }
  .btn-gray:hover { background: #5a6268; color: #fff; }

  .summary-box { border: 1px solid #141414; padding: 28px 28px 30px; }
  .summary-box h3 { font-size: 17px; font-weight: 800; text-transform: uppercase; letter-spacing: .4px; margin: 0 0 22px; color: #141414; }
  .sum-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; font-size: 13.5px; padding: 13px 0; border-bottom: 1px solid #eee; color: #4A4A4A; }
  .sum-row span:first-child { font-weight: 600; text-transform: uppercase; font-size: 13.5px; }
  .sum-row.total { border-bottom: none; padding-top: 16px; }
  .sum-row.total span:last-child { font-weight: 800; font-size: 22px; color: #141414; }
  .btn-wa { width: 100%; background: #25D366; color: #fff; border: none; padding: 15px; font-size: 13.5px; font-weight: 800; letter-spacing: .4px; cursor: pointer; margin-top: 22px; display: flex; align-items: center; justify-content: center; gap: 10px; text-decoration: none; text-transform: uppercase; }
  .btn-wa:hover { filter: brightness(.95); color: #fff; }
  .btn-checkout { width: 100%; background: #141414; color: #fff; border: none; padding: 16px; font-size: 14.5px; font-weight: 800; letter-spacing: .4px; cursor: pointer; margin-top: 12px; display: flex; align-items: center; justify-content: center; text-decoration: none; text-transform: uppercase; }
  .btn-checkout:hover { background: #000; color: #fff; }
  .link-extra { display: block; text-align: center; font-size: 13.5px; font-weight: 700; color: #141414; margin-top: 14px; text-decoration: none; }
  .link-extra:hover { text-decoration: underline; }

  .wishlist-empty { text-align: center; padding: 45px; border: 1px solid #eee; background: #fff; }

  .cart-alert { padding: 12px 16px; font-size: 13.5px; font-weight: 600; margin-bottom: 14px; border: 1px solid; }
  .cart-alert.ok { background: #f0f9f4; border-color: #9ed8b8; color: #146c43; }
  .cart-alert.err { background: #fdf1f1; border-color: #eab5b5; color: #b02a37; }
  .cart-alert ul { margin: 0; padding-left: 18px; font-weight: 500; }
  .wishlist-empty p { margin-bottom: 20px; color: #333; font-size: 15px; }
  .btn-shop { display: inline-block; padding: 10px 18px; background: #D4AF37; border: 1px solid #D4AF37; color: #171717; text-decoration: none; font-weight: 600; }
  .btn-shop:hover { background: #9c7c2a; border-color: #9c7c2a; color: #171717; text-decoration: none; }

  @media (max-width: 820px) {
    .cart-page { padding-top: 135px !important; }
    .cart-title { font-size: 22px; }
    .cart-table-head { display: none; }
    .cart-row { grid-template-columns: 96px minmax(0,1fr); gap: 14px; }
    .prod-img { width: 96px; }
    .cell-harga, .cell-qty, .cell-sub { grid-column: 2; }
    .cell-harga { padding-top: 6px; }
  }

  /* Keranjang menggunakan sistem panel yang sama dengan checkout. */
  .cart-page { background: #f2f4f6; min-height: 70vh; padding: 90px 0 42px !important; }
  .cart-wrap { width: min(calc(100% - 72px), 1180px); max-width: none; box-sizing: border-box; padding: 0; }
  .cart-title { margin: 0 0 15px; text-align: left; font-size: 20px; letter-spacing: -.3px; }
  .cart-title::after { display: none; }
  .cart-title small { color: #7b8490; font-size: 12px; font-weight: 500; }
  .cart-grid { grid-template-columns: minmax(0, 1fr) 304px; gap: 18px; }
  .cart-grid > div:first-child, .summary-box { background: #f8fafc; border: 1px solid #e5e9ee; border-radius: 7px; padding: 17px; }
  .cart-table-head { color: #737d88; font-size: 10px; letter-spacing: .25px; border-color: #e5e9ee; }
  .cart-row { padding: 17px 0; border-color: #e5e9ee; }
  .prod-img { border-radius: 5px; }
  .summary-box { position: sticky; top: 20px; padding: 17px; }
  .summary-box h3 { margin-bottom: 12px; padding-bottom: 11px; border-bottom: 1px solid #e5e9ee; color: #202734; font-size: 16px; font-weight: 700; letter-spacing: 0; text-transform: none; }
  .sum-row { padding: 10px 0; border-color: #e8edf2; color: #646b73; font-size: 12px; }
  .sum-row span:first-child { font-size: 12px; font-weight: 500; text-transform: none; }
  .sum-row.total { padding-top: 14px; }
  .sum-row.total span:last-child { color: #303946; font-size: 19px; }
  .btn-wa { display: none; }
  .btn-checkout { min-height: 44px; margin-top: 12px; border-radius: 5px; background: #d4af37; padding: 12px; font-size: 13px; letter-spacing: .1px; text-transform: none; }
  .btn-checkout:hover { background: #bd9824; }
  .btn-gray, .btn-shop { border-radius: 5px; }
  .link-extra { color: #707985; font-size: 12px; }
  .wishlist-empty { border: 1px solid #e5e9ee; border-radius: 7px; background: #f8fafc; }
  @media (min-width: 701px) and (max-width: 1199px) {
    .cart-grid { grid-template-columns: minmax(0, 1fr) 280px; gap: 14px; }
    .cart-table-head { display: none; }
    .cart-row { grid-template-columns: 78px minmax(0, 1fr) auto; gap: 10px; padding: 14px 0; }
    .prod-img { width: 78px; }
    .cart-row > div:first-child { grid-row: 1 / span 3; }
    .cart-row > div:nth-child(2) { grid-column: 2; grid-row: 1; }
    .cart-row .cell-harga { grid-column: 2; grid-row: 2; }
    .cart-row .cell-qty { grid-column: 2; grid-row: 3; }
    .cart-row .cell-sub { grid-column: 3; grid-row: 1 / span 3; }
  }
  @media (max-width: 700px) {
    .cart-page { padding-top: 72px !important; }
    .cart-wrap { width: calc(100% - 24px); padding: 0; }
    .cart-grid { grid-template-columns: 1fr; gap: 12px; }
    .cart-grid > div:first-child, .summary-box { padding: 13px; }
    .summary-box { position: static; }
    .cart-row { grid-template-columns: 68px minmax(0,1fr); gap: 9px; }
    .prod-img { width: 68px; }
    /* Harga | Qty | Subtotal dalam satu baris rapi di bawah detail */
    .row-meta {
      display: flex;
      grid-column: 2;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px 12px;
      width: 100%;
      padding-top: 6px;
    }
    .cell-harga { padding-top: 0; }
    .cell-sub { margin-left: auto; }
    /* Target sentuh lebih besar */
    .qty-stepper button { width: 42px; height: 44px; font-size: 18px; }
    .qty-stepper input { width: 44px; font-size: 15px; }
    .color-dot { width: 36px; height: 36px; }
    .size-mini { min-width: 46px; height: 44px; padding: 0 14px; }
    .remove-x { padding: 10px; margin: -10px -8px; font-size: 18px; }
    /* Tombol kosongkan: ringan, full-width, bukan blok abu besar */
    .btn-gray {
      display: block;
      width: 100%;
      text-align: center;
      background: #fff;
      color: #6c757d;
      border: 1px solid #ced4da;
      padding: 13px 16px;
      border-radius: 5px;
      font-size: 12.5px;
    }
    .btn-gray:hover { background: #f1f3f5; color: #5a6268; }
  }
</style>

<main class="cart-page">
  <div class="cart-wrap">

    @php
      $cartCount = $items->count();
      $cartQty = $items->sum('qty');
      $subtotal = 0;
      foreach ($items as $it) { $subtotal += $it->price * $it->qty; }
      $waNumber = "62882005332646";
      $waText = "Halo Admin Azzahera, saya ingin beli:\n";
      foreach ($items as $it) {
        $c = $it->options->color ?? null;
        $s = $it->options->size ?? null;
        $attr = ($c ? " (Warna: ".$c.")" : "") . ($s ? " (Ukuran: ".$s.")" : "");
        $waText .= "- ".$it->name.$attr." (Qty: ".$it->qty.")\n";
      }
      $waText .= "\nTotal: Rp " . number_format($subtotal, 0, ',', '.');
      $waLink = "https://wa.me/".$waNumber."?text=".urlencode($waText);
      $productsMap = $productsById ?? collect();
    @endphp

    <h2 class="cart-title">Keranjang Pembelian <small>{{ $cartQty }} barang</small></h2>

    @if(session('success'))
      <div class="cart-alert ok">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="cart-alert err">{{ session('error') }}</div>
    @endif
    @if($errors->any())
      <div class="cart-alert err">
        <ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
      </div>
    @endif

    @if($cartCount > 0)
    <div class="cart-grid">
      {{-- KIRI: tabel produk --}}
      <div>
        <div class="cart-table-head">
          <div>Produk</div>
          <div>Detail &amp; Pilihan Varian</div>
          <div>Harga</div>
          <div>Quantity</div>
          <div>Subtotal</div>
        </div>

        @foreach($items as $item)
          @php
            $prod = $productsMap->get($item->id);
            $img = $item->options->image ?? optional($item->model)->image ?? null;
            $imgUrl = $img ? asset('storage/products/' . $img) : asset('images/no-image.svg');
            $curColor = $item->options->color ?? null;
            $curSize = $item->options->size ?? null;
            $lineTotal = $item->price * $item->qty;
            $prodColors = $prod ? $prod->colors : collect();
            $prodSizes = ($prod && $prod->sizes) ? array_values(array_filter(array_map('trim', explode(',', $prod->sizes)), fn ($v) => $v !== '')) : [];
          @endphp
          <div class="cart-row">
            <div>
              <img class="prod-img" src="{{ $imgUrl }}" alt="{{ $item->name }}" loading="lazy" onerror="this.src='{{ asset('images/no-image.svg') }}'" />
            </div>
            <div>
              <p class="detail-name">{{ $item->name }}</p>
              <p class="pick-line">Pilihan Anda:
                <em>{{ $curColor ?? '-' }}{{ $curSize ? ', Size ' . $curSize : '' }}</em>
              </p>

              @if($prodColors->count() > 0)
                <p class="pick-label">PILIH WARNA:</p>
                <form class="pick-form" method="POST" action="{{ route('cart.variant.update', ['rowId' => $item->rowId]) }}">
                  @csrf @method('PUT')
                  <input type="hidden" name="size" value="{{ $curSize }}">
                  <div class="color-dots">
                    @foreach($prodColors as $pc)
                      @php
                        // Kode warna kosong di DB -> pakai foto varian sebagai isi bulatan
                        $dotStyle = $pc->color_code
                          ? 'background: '.$pc->color_code.';'
                          : ($pc->image
                            ? "background-image: url('".asset('storage/products/'.$pc->image)."');background-size: cover;background-position: center;background-color: #eee;"
                            : 'background: #dddddd;');
                      @endphp
                      <button type="submit" name="color" value="{{ $pc->color }}" title="{{ $pc->color }}"
                        class="color-dot {{ $curColor === $pc->color ? 'active' : '' }}"
                        style="{{ $dotStyle }}"></button>
                    @endforeach
                  </div>
                </form>
              @elseif($curColor)
                <p class="pick-line" style="margin-top:10px;">Warna: {{ $curColor }}</p>
              @endif

              @if(count($prodSizes) > 0)
                <p class="pick-label">PILIH UKURAN:</p>
                <form class="pick-form" method="POST" action="{{ route('cart.variant.update', ['rowId' => $item->rowId]) }}">
                  @csrf @method('PUT')
                  <input type="hidden" name="color" value="{{ $curColor }}">
                  <div class="size-row">
                    @foreach($prodSizes as $sz)
                      <button type="submit" name="size" value="{{ $sz }}"
                        class="size-mini {{ $curSize === $sz ? 'active' : '' }}">{{ $sz }}</button>
                    @endforeach
                  </div>
                </form>
              @elseif($curSize)
                <p class="pick-line" style="margin-top:10px;">Ukuran: {{ $curSize }}</p>
              @endif
            </div>
            <div class="row-meta">
              <div class="cell-harga">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
              <div class="cell-qty">
                <div class="qty-stepper">
                  <form method="POST" action="{{ route('cart.quantity.decrease', ['rowId' => $item->rowId]) }}">
                    @csrf @method('PUT')
                    <button type="submit" {{ $item->qty <= 1 ? 'disabled' : '' }}>−</button>
                  </form>
                  <input value="{{ $item->qty }}" readonly />
                  <form method="POST" action="{{ route('cart.quantity.increase', ['rowId' => $item->rowId]) }}">
                    @csrf @method('PUT')
                    <button type="submit">+</button>
                  </form>
                </div>
              </div>
              <div class="cell-sub">
                <span class="val">Rp {{ number_format($lineTotal, 0, ',', '.') }}</span>
                <form method="POST" action="{{ route('cart.remove', ['rowId' => $item->rowId]) }}" onsubmit="return confirm('Hapus produk ini?')" style="margin:0;">
                  @csrf @method('DELETE')
                  <button type="submit" class="remove-x" title="Hapus">✕</button>
                </form>
              </div>
            </div>
          </div>
        @endforeach

        <div style="margin-top:26px;">
          <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan semua keranjang?')" style="margin:0;">
            @csrf @method('DELETE')
            <button class="btn-gray" type="submit">Kosongkan Keranjang</button>
          </form>
        </div>
      </div>

      {{-- KANAN: total --}}
      <div>
        <div class="summary-box">
          <h3>Ringkasan Pesanan</h3>
          <div class="sum-row"><span>Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
          <div class="sum-row"><span>Pengiriman</span><span>Dihitung saat checkout</span></div>
          <div class="sum-row total"><span>Total</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>

          <a href="{{ $waLink }}" target="_blank" class="btn-wa">
            <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16"><path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93a7.898 7.898 0 0 0-2.327-5.607zM7.994 14.52a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/></svg>
            Bayar via WhatsApp
          </a>
          <a href="{{ route('cart.checkout') }}" class="btn-checkout">Lanjut ke Pengiriman</a>
          <a href="{{ route('shop.index') }}" class="link-extra">+ Tambah Produk Lain</a>
        </div>
      </div>
    </div>
    @else
      <div class="wishlist-empty">
        <p>Belum ada produk di keranjang.</p>
        <a href="{{ route('shop.index') }}" class="btn-shop">Belanja Sekarang</a>
      </div>
    @endif
  </div>
</main>
@endsection
