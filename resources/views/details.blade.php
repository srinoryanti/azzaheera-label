@extends('layouts.app')

@section('content')
<style>
  /* Gaya polos seperti web online: tanpa card/box, background putih */
  .pd-page { background: #fff; min-height: 60vh; }
  .pd-wrap { max-width: 1200px; margin: 0 auto; padding: 18px 20px 60px; }
  .pd-breadcrumb { font-size: 13px; color: #777; margin-bottom: 18px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; text-transform: uppercase; letter-spacing: .3px; }
  .pd-breadcrumb a { color: #111; text-decoration: none; font-weight: 600; }
  .pd-breadcrumb a:hover { color: #111; text-decoration: underline; }
  .pd-breadcrumb span.current { color: #111; font-weight: 400; }

  .pd-grid { display: grid; grid-template-columns: 480px 1fr; gap: 48px; align-items: start; }
  /* min-width:0 mencegah konten (thumbnail strip) mendorong grid item melebihi viewport */
  .pd-grid > .pd-card { min-width: 0; }
  @media (max-width: 992px) { .pd-grid { grid-template-columns: 1fr; gap: 24px; } }

  .pd-card { background: transparent; border: none; border-radius: 0; padding: 0; box-shadow: none; }

  /* Galeri polos: thumbnail strip di bawah seperti semula, tanpa panah/counter box */
  .product-main-wrap { position: relative; min-width: 0; }
  .product-main-image img { width: 100%; aspect-ratio: 4/5; object-fit: cover; border-radius: 12px; background: #f5f5f5; transition: opacity .18s ease; display: block; }
  .product-main-image img.is-fading { opacity: 0; }
  .gallery-arrow, .gallery-counter { display: none; }
  .product-thumbnails { display: flex; flex-direction: row; gap: 12px; margin-top: 12px; overflow-x: auto; padding-bottom: 2px; }
  .thumb-img { width: 88px; height: 104px; object-fit: cover; border: 1px solid #e5e5e5; border-radius: 10px; cursor: pointer; transition: .2s; flex-shrink: 0; background: #f5f5f5; }
  .thumb-img:hover, .thumb-img.active { border-color: #111; box-shadow: none; }

  /* Info polos */
  .pd-title { font-size: 28px; font-weight: 700; color: #111; line-height: 1.3; margin: 0 0 10px; }
  .pd-submeta { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; font-size: 13px; color: #777; margin-bottom: 14px; }
  .pd-submeta .sep { width: 1px; height: 14px; background: #ddd; }
  .pd-submeta .stock-ok { color: #146c43; font-weight: 600; }
  .pd-submeta .stock-low { color: #c2410c; font-weight: 600; }
  .pd-submeta .stock-out { color: #b91c1c; font-weight: 600; }
  .reviews-group { display: inline-flex; gap: 2px; align-items: center; }
  .review-star { width: 14px; height: 14px; fill: #E8A93D; }
  .review-star--empty { fill: #E0E0E0 !important; }

  .pd-pricebox { background: transparent; border: none; border-radius: 0; padding: 0; display: block; margin-bottom: 16px; }
  .pd-price { font-size: 26px; font-weight: 800; color: #111; letter-spacing: 0; }
  .pd-price s { font-size: 15px; font-weight: 400; color: #999; margin-right: 6px; }
  .pd-disc { background: transparent; color: #b91c1c; font-size: 13px; font-weight: 700; padding: 0; border-radius: 0; margin-left: 8px; }

  .pd-shortdesc { font-size: 14.5px; color: #333; line-height: 1.8; margin: 0 0 20px; }

  .product-colors { margin: 0 0 18px; }
  .product-colors__label { font-size: 12.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; color: #777; margin-bottom: 9px; display: block; }
  .product-colors__label strong { color: #111; }
  .product-colors__dots { display: flex; gap: 12px; flex-wrap: wrap; }
  /* Kotak polos tanpa shadow emas */
  .product-color-dot { width: 76px; border-radius: 8px; border: 1px solid #ddd; cursor: pointer; transition: .2s; padding: 0; overflow: hidden; background: #fff; display: flex; flex-direction: column; align-items: stretch; }
  .product-color-dot__img { width: 100%; height: 84px; object-fit: cover; display: block; background: #f5f5f5; }
  .product-color-dot__initial { width: 100%; height: 84px; display: flex; align-items: center; justify-content: center; font-size: 22px; font-weight: 800; color: #111; background: #f5f5f5; }
  .product-color-dot__name { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; white-space: normal; font-size: 11px; font-weight: 600; color: #333; text-align: center; padding: 5px 4px; border-top: 1px solid #eee; min-height: 2.7em; }
  .product-color-dot:hover { transform: none; border-color: #111; }
  .product-color-dot.active { border-color: #111; box-shadow: none; }
  .product-color-dot.active .product-color-dot__name { color: #111; font-weight: 800; }

  .product-sizes { margin: 0 0 18px; }
  .product-sizes__label { font-size: 12.5px; font-weight: 600; text-transform: uppercase; letter-spacing: .4px; color: #777; margin-bottom: 9px; display: block; }
  .product-sizes__label strong { color: #111; }
  .product-sizes__list { display: flex; gap: 8px; flex-wrap: wrap; }
  .size-chip { min-width: 44px; height: 40px; padding: 0 14px; border-radius: 0; border: 1px solid #ddd; background: #fff; font-size: 13.5px; font-weight: 600; color: #111; cursor: pointer; transition: .15s; }
  .size-chip:hover { border-color: #111; }
  .size-chip.active { background: #111; border-color: #111; color: #fff; }

  .pd-buyrow { display: flex; align-items: stretch; gap: 14px; margin: 6px 0; flex-wrap: wrap; }
  /* Qty kotak persegi seperti web online */
  .qty-control { display: inline-flex; align-items: center; border: 1px solid #ddd; border-radius: 0; overflow: hidden; background: #fff; height: 52px; width: auto; position: relative; flex-shrink: 0; }
  .qty-control__number { width: 52px; border: none; text-align: center; font-weight: 600; font-size: 15px; color: #111; outline: none; background: transparent; height: 100%; -moz-appearance: textfield; appearance: textfield; }
  .qty-control__number::-webkit-outer-spin-button, .qty-control__number::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
  .qty-control__reduce, .qty-control__increase { position: static; width: 42px; height: 100%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 19px; font-weight: 400; color: #111; cursor: pointer; user-select: none; background: transparent; border: none; }
  .qty-control__reduce:hover, .qty-control__increase:hover { color: #111; }
  .btn-addtocart { flex: 1; min-width: 200px; height: 52px; border: none; border-radius: 0; background: #1a1a1a; color: #fff; font-weight: 700; font-size: 14px; letter-spacing: .6px; text-transform: uppercase; cursor: pointer; transition: .18s; display: inline-flex; align-items: center; justify-content: center; gap: 9px; text-decoration: none; padding: 0 26px; box-sizing: border-box; }
  .btn-addtocart:hover { background: #000; color: #fff; }
  .btn-addtocart:disabled { background: #eee; color: #999; cursor: not-allowed; }
  /* Favorit jadi teks polos seperti web online, tanpa lingkaran box */
  .btn-wish { width: auto; height: auto; min-height: 44px; flex-shrink: 0; border: none; border-radius: 0; background: transparent; display: inline-flex; align-items: center; gap: 6px; cursor: pointer; color: #111; transition: .15s; text-decoration: none; font-size: 14px; padding: 0; }
  .btn-wish:hover { border-color: transparent; background: transparent; text-decoration: underline; }
  .btn-wish.filled-heart { color: #111; border-color: transparent; background: transparent; }
  .btn-wish svg { width: 18px; height: 18px; }

  /* Chat dengan penjual */
  .btn-chat-seller { display: inline-flex; align-items: center; justify-content: center; gap: 9px; width: 100%; margin-top: 20px; height: 48px; border: 1.5px solid #D4AF37; border-radius: 0; background: #fff; color: #9c7c2a; font-weight: 700; font-size: 13px; letter-spacing: .6px; text-transform: uppercase; cursor: pointer; transition: .18s; text-decoration: none; padding: 0 20px; box-sizing: border-box; }
  .btn-chat-seller:hover { background: #D4AF37; color: #141414; border-color: #D4AF37; }
  .btn-chat-seller svg { width: 17px; height: 17px; }

  .pd-meta { margin-top: 24px; border-top: none; padding-top: 0; display: flex; flex-direction: column; gap: 6px; font-size: 13px; }
  .pd-meta .meta-item { display: flex; gap: 8px; color: #777; }
  .pd-meta .meta-item label { min-width: 70px; font-weight: 400; text-transform: uppercase; font-size: 12px; letter-spacing: .4px; padding-top: 1px; }
  .pd-meta .meta-item span { color: #333; overflow-wrap: anywhere; }

  /* Tabs polos: tanpa box, hanya garis bawah */
  .pd-tabs { margin-top: 40px; }
  .pd-tabs .nav-tabs { border: none; border-bottom: 1px solid #eee; display: flex; gap: 28px; margin-bottom: 0; background: transparent; border-radius: 0; padding: 0; width: 100%; }
  .pd-tabs .nav-link_underscore { border: none; border-bottom: 2px solid transparent; border-radius: 0; padding: 10px 2px; font-size: 13px; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: .4px; margin-bottom: -1px; }
  .pd-tabs .nav-link_underscore.active { background: transparent; color: #111; border-bottom-color: #111; }
  .pd-tabs .nav-link_underscore::after { display: none !important; content: none !important; }
  .pd-tabbody { background: transparent; border: none; border-radius: 0; padding: 20px 0; margin-top: 0; box-shadow: none; font-size: 14.5px; line-height: 1.8; color: #333; }

  .product-reviews { display: flex; flex-direction: column; gap: 0; }
  .product-review-item { display: flex; gap: 14px; padding: 16px 0; border: none; border-bottom: 1px solid #eee; border-radius: 0; background: transparent; }
  .product-review-avatar { flex-shrink: 0; width: 42px; height: 42px; border-radius: 50%; background: #111; color: #fff; font-weight: 700; font-size: 18px; display: flex; align-items: center; justify-content: center; }
  .product-review-body { flex: 1; min-width: 0; }
  .product-review-head { display: flex; align-items: baseline; gap: 10px; margin-bottom: 4px; }
  .product-review-head strong { font-size: 14px; color: #171717; }
  .product-review-date { font-size: 12px; color: #999; }
  .product-review-stars { margin-bottom: 6px; }
  .product-review-text { margin: 0; font-size: 14px; line-height: 1.7; color: #333; text-align: left; }

  /* Produk terkait polos: tanpa card box/shadow */
  .pd-related { margin-top: 40px; }
  .pd-related__title { font-size: 20px; font-weight: 700; color: #111; margin: 0 0 18px; }
  .pd-related__grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 20px; }
  .rel-card { display: block; background: transparent; border: none; border-radius: 0; overflow: hidden; text-decoration: none; color: inherit; transition: .2s; }
  .rel-card:hover { transform: none; box-shadow: none; opacity: .85; }
  .rel-card img { width: 100%; aspect-ratio: 4/5; object-fit: cover; background: #f5f5f5; display: block; border-radius: 8px; }
  .rel-card__body { padding: 10px 0 0; }
  .rel-card__name { font-size: 14px; font-weight: 600; color: #111; line-height: 1.4; margin: 0 0 6px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.8em; }
  .rel-card__price { font-size: 14px; font-weight: 700; color: #111; margin: 0; }
  .rel-card__price s { font-size: 12px; font-weight: 400; color: #999; margin-right: 4px; }

  /* Sticky bar dimatikan agar polos seperti web online */
  .pd-stickybar { display: none !important; }

  @media (max-width: 992px) {
    .pd-related__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }

  @media (max-width: 768px) {
    .pd-wrap { padding-bottom: 40px; }
  }

  @media (max-width: 640px) {
    .pd-card { padding: 0; }
    .pd-title { font-size: 22px; }
    .pd-price { font-size: 22px; }
    .pd-pricebox { padding: 0; }
    /* Breadcrumb panjang: bungkus, jangan terpotong */
    .pd-breadcrumb { white-space: normal; overflow: visible; text-overflow: clip; line-height: 1.6; }
    /* Qty tetap ringkas di satu baris dengan tombol beli */
    .pd-buyrow { gap: 10px; flex-wrap: wrap; }
    .pd-buyrow .qty-control { flex: 0 0 auto; width: auto; height: 48px; }
    .pd-buyrow .qty-control__reduce, .pd-buyrow .qty-control__increase { width: 40px; }
    .pd-buyrow .qty-control__number { flex: none; width: 46px; }
    .pd-buyrow .btn-addtocart { flex: 1 1 150px; min-width: 0; height: 48px; font-size: 13px; padding: 0 14px; letter-spacing: .4px; }
    .pd-tabs .nav-link_underscore { padding: 10px 2px; font-size: 12px; }
    .pd-tabbody { padding: 16px 0; }
    .thumb-img { width: 72px; height: 86px; }
    .size-chip { height: 44px; min-width: 48px; }
    .product-review-item { padding: 13px 0; gap: 10px; }
    .rel-card__name { font-size: 12.5px; }
  }
</style>

<main class="pd-page pt-90">
  <div class="pd-wrap">
    @include('partials.flash')
    <div class="pd-breadcrumb">
      <a href="{{ route('home.index') }}">Beranda</a> &nbsp;/&nbsp;
      <a href="{{ route('shop.index') }}">Shop</a> &nbsp;/&nbsp;
      <span class="current">{{ $product->name }}</span>
    </div>

    @php
      $reviewCount = $product->reviews->count();
      $avgRating = $reviewCount > 0 ? (int) round($product->reviews->avg('rating')) : 0;
      $isSale = $product->sale_price && $product->sale_price < $product->regular_price;
      $activePrice = $isSale ? $product->sale_price : $product->regular_price;
      $discPct = $isSale ? (int) round(($product->regular_price - $product->sale_price) / $product->regular_price * 100) : 0;
      $galleryCount = 1 + ($product->images ? count(array_filter(array_map('trim', explode(',', $product->images)))) : 0);
      $sizes = $product->sizes ? array_values(array_filter(array_map('trim', explode(',', $product->sizes)), fn ($v) => $v !== '')) : [];
      $hasSizes = count($sizes) > 0;
      $outOfStock = $product->quantity <= 0;
    @endphp

    <div class="pd-grid">
      {{-- Galeri --}}
      <div class="pd-card">
        <div class="product-main-wrap">
          <div class="product-main-image">
            <img id="mainProductImage" src="{{ asset('storage/products/' . $product->image) }}"
                 alt="{{ $product->name }}" loading="eager" decoding="async">
          </div>
          @if ($galleryCount > 1)
            <button type="button" class="gallery-arrow gallery-prev" aria-label="Foto sebelumnya" onclick="moveGalleryImage(-1)">&#8249;</button>
            <button type="button" class="gallery-arrow gallery-next" aria-label="Foto berikutnya" onclick="moveGalleryImage(1)">&#8250;</button>
            <span class="gallery-counter"><span id="galleryCurrent">1</span> / {{ $galleryCount }}</span>
          @endif
        </div>
        <div class="product-thumbnails">
          <img src="{{ asset('storage/products/' . $product->image) }}" class="thumb-img active"
               loading="eager" decoding="async" onclick="changeProductImage(this)" alt="{{ $product->name }}">
          @if(!empty($product->images))
            @foreach(explode(',', $product->images) as $gimg)
              @php $gimg = trim($gimg); @endphp
              @if(!empty($gimg))
                <img src="{{ asset('storage/products/' . $gimg) }}" class="thumb-img"
                     loading="lazy" decoding="async" onclick="changeProductImage(this)" alt="{{ $product->name }}">
              @endif
            @endforeach
          @endif
        </div>
      </div>

      {{-- Info --}}
      <div class="pd-card">
        <h1 class="pd-title">{{ $product->name }}</h1>

        <div class="pd-submeta">
          @if($reviewCount > 0)
            <span class="reviews-group">
              @for ($i = 0; $i < 5; $i++)
                <svg class="review-star {{ $i < $avgRating ? '' : 'review-star--empty' }}" viewBox="0 0 9 9"><use href="#icon_star" /></svg>
              @endfor
            </span>
            <span>{{ $reviewCount }} ulasan</span>
            <span class="sep"></span>
          @else
            <span>Belum ada ulasan</span>
            <span class="sep"></span>
          @endif
          @if($product->quantity <= 0)
            <span class="stock-out">Stok Habis</span>
          @elseif($product->quantity <= 5)
            <span class="stock-low"><i class="fa fa-fire" aria-hidden="true"></i> Tersisa {{ $product->quantity }} pcs</span>
          @else
            <span class="stock-ok">Stok: {{ $product->quantity }}</span>
          @endif
        </div>

        <div class="pd-pricebox">
          <span class="pd-price">
            @if($isSale)<s>Rp {{ number_format($product->regular_price, 0, ',', '.') }}</s>@endif
            Rp {{ number_format($activePrice, 0, ',', '.') }}
          </span>
          @if($isSale)<span class="pd-disc">-{{ $discPct }}%</span>@endif
        </div>

        @if($product->short_description)
          <p class="pd-shortdesc">{{ $product->short_description }}</p>
        @endif

        @if($product->colors && $product->colors->count() > 0)
          <div class="product-colors">
            <span class="product-colors__label">Warna: <strong id="selectedColorName">{{ $product->colors->first()->color }}</strong></span>
            <div class="product-colors__dots">
              @foreach($product->colors as $pc)
                <button type="button" class="product-color-dot {{ $loop->first ? 'active' : '' }}"
                  title="{{ $pc->color }}" aria-label="Warna {{ $pc->color }}" data-color="{{ $pc->color }}"
                  @if($pc->image) data-image="{{ asset('storage/products/' . $pc->image) }}" @endif
                  onclick="selectProductColor(this)">
                  @if($pc->image)
                    <img class="product-color-dot__img" src="{{ asset('storage/products/' . $pc->image) }}" alt="{{ $pc->color }}" loading="lazy" decoding="async">
                  @else
                    <span class="product-color-dot__initial">{{ strtoupper(mb_substr($pc->color, 0, 1)) }}</span>
                  @endif
                  <span class="product-color-dot__name">{{ $pc->color }}</span>
                </button>
              @endforeach
            </div>
          </div>
        @endif

        @if($hasSizes)
          <div class="product-sizes">
            <span class="product-sizes__label">Ukuran: <strong id="selectedSizeName">{{ $sizes[0] }}</strong></span>
            <div class="product-sizes__list">
              @foreach($sizes as $sz)
                <button type="button" class="size-chip {{ $loop->first ? 'active' : '' }}"
                  data-size="{{ $sz }}" aria-label="Ukuran {{ $sz }}"
                  onclick="selectProductSize(this)">{{ $sz }}</button>
              @endforeach
            </div>
          </div>
        @endif

        @if(Cart::instance('cart')->content()->where('id', $product->id)->count() > 0)
          <div class="pd-buyrow">
            <a href="{{ route('cart.index') }}" class="btn-addtocart">Lihat Keranjang</a>
          </div>
          <div style="margin-top:22px;">
            @if(Cart::instance('wishlist')->content()->where('id', $product->id)->count() > 0)
              <a href="javascript:void(0)" class="btn-wish filled-heart" title="Hapus dari favorit" onclick="document.getElementById('frm-remove-item').submit();">
                <svg viewBox="0 0 20 20" fill="currentColor"><use href="#icon_heart" /></svg>
                <span>Hapus dari favorit</span>
              </a>
            @else
              <a href="javascript:void(0)" class="btn-wish" title="Tambah ke favorit" onclick="document.getElementById('wishlist-form').submit();">
                <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><use href="#icon_heart" /></svg>
                <span>Tambah ke favorit</span>
              </a>
            @endif
          </div>
        @else
          <form name="addtocart-form" method="post" action="{{ route('cart.add') }}">
            @csrf
            <div class="pd-buyrow">
              <div class="qty-control position-relative">
                <div class="qty-control__reduce">-</div>
                <input type="number" name="quantity" value="1" min="1" class="qty-control__number text-center">
                <div class="qty-control__increase">+</div>
              </div>
              <input type="hidden" name="id" value="{{ $product->id }}" />
              <input type="hidden" name="name" value="{{ $product->name }}" />
              <input type="hidden" name="price" value="{{ $activePrice }}" />
              @if($product->colors && $product->colors->count() > 0)
                <input type="hidden" name="color" id="selectedColorInput" value="{{ $product->colors->first()->color }}" />
              @endif
              @if($hasSizes)
                <input type="hidden" name="size" id="selectedSizeInput" value="{{ $sizes[0] }}" />
              @endif
              <button type="submit" class="btn-addtocart" {{ $outOfStock ? 'disabled' : '' }}>
                @if($outOfStock)
                  Stok Habis
                @else
                  Masukkan Keranjang
                @endif
              </button>
            </div>
            <div style="margin-top:22px;">
              @if(Cart::instance('wishlist')->content()->where('id', $product->id)->count() > 0)
                <a href="javascript:void(0)" class="btn-wish filled-heart" title="Hapus dari favorit" onclick="document.getElementById('frm-remove-item').submit();">
                  <svg viewBox="0 0 20 20" fill="currentColor"><use href="#icon_heart" /></svg>
                  <span>Hapus dari favorit</span>
                </a>
              @else
                <a href="javascript:void(0)" class="btn-wish" title="Tambah ke favorit" onclick="document.getElementById('wishlist-form').submit();">
                  <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><use href="#icon_heart" /></svg>
                  <span>Tambah ke favorit</span>
                </a>
              @endif
            </div>
          </form>
        @endif

        @if(Cart::instance('wishlist')->content()->where('id', $product->id)->count() > 0)
          <form method="POST" action="{{ route('wishlist.item.remove', ['rowId' => Cart::instance('wishlist')->content()->where('id', $product->id)->first()->rowId]) }}" id="frm-remove-item">
            @csrf @method('DELETE')
          </form>
        @else
          <form method="POST" action="{{ route('wishlist.add') }}" id="wishlist-form">
            @csrf
            <input type="hidden" name="id" value="{{ $product->id }}" />
            <input type="hidden" name="name" value="{{ $product->name }}" />
            <input type="hidden" name="price" value="{{ $activePrice }}" />
            <input type="hidden" name="quantity" value="1" />
          </form>
        @endif

        <form method="POST" action="{{ route('user.chat.start') }}">
          @csrf
          <input type="hidden" name="product_id" value="{{ $product->id }}">
          <button type="submit" class="btn-chat-seller">
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M21 12a8 8 0 0 1-8 8H4l1.7-3.4A8 8 0 1 1 21 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
            </svg>
            Chat dengan Penjual
          </button>
        </form>

        <div class="pd-meta">
          <div class="meta-item"><label>SKU</label><span>{{ $product->SKU }}</span></div>
          <div class="meta-item"><label>Kategori</label><span>{{ optional($product->category)->name ?? '-' }}</span></div>
        </div>
      </div>
    </div>

    {{-- Tabs --}}
    <div class="pd-tabs">
      <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore active" id="tab-description-tab" data-bs-toggle="tab" href="#tab-description" role="tab">Deskripsi</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link nav-link_underscore" id="tab-reviews-tab" data-bs-toggle="tab" href="#tab-reviews" role="tab">Ulasan ({{ $reviewCount }})</a>
        </li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active pd-tabbody" id="tab-description" role="tabpanel">
          {!! nl2br(e($product->description)) !!}
        </div>
        <div class="tab-pane fade pd-tabbody" id="tab-reviews" role="tabpanel">
          {{-- Form ulasan pembeli — hanya untuk yang sudah beli & terima produk ini --}}
          @auth
            @if(!empty($userReview))
              <div class="alert alert-success" style="border-radius:12px;font-size:13.5px;">
                Anda sudah menilai produk ini ({{ $userReview->rating }}/5). Mengirim lagi akan memperbarui ulasan Anda.
              </div>
            @endif
            @if(!empty($canReview))
              <form method="POST" action="{{ route('reviews.store') }}" class="review-form mb-4" style="background:#faf7f0;border:1px solid #e7dfcb;border-radius:14px;padding:18px;">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <p class="fw-bold mb-2" style="font-size:14px;color:#141414;">Tulis ulasan Anda</p>
                <div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
                  <span style="font-size:13px;font-weight:600;color:#4A4A4A;">Rating Anda:</span>
                  <span class="review-stars" role="radiogroup" aria-label="Rating">
                    @for($r = 5; $r >= 1; $r--)
                      <input type="radio" name="rating" id="star{{ $r }}" value="{{ $r }}" {{ (int) old('rating', optional($userReview)->rating ?? 5) === $r ? 'checked' : '' }} required>
                      <label for="star{{ $r }}" title="{{ $r }} bintang">
                        <svg class="review-star review-star--input" viewBox="0 0 9 9"><use href="#icon_star" /></svg>
                      </label>
                    @endfor
                  </span>
                  <strong id="ratingLabel" style="font-size:13px;color:#9c7c2a;">{{ old('rating', optional($userReview)->rating ?? 5) }}/5</strong>
                </div>
                <textarea name="review" rows="4" class="form-control" style="border-radius:12px;" placeholder="Bagaimana kualitas produk ini? Tulis pengalaman Anda…" spellcheck="false" autocomplete="off" autocapitalize="sentences" required>{{ old('review', optional($userReview)->review) }}</textarea>
                @error('review')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                @error('rating')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                <button type="submit" class="btn-addtocart mt-3" style="min-width:0;">Kirim Ulasan</button>
              </form>
              <style>
                .review-form .review-stars { display: inline-flex; flex-direction: row-reverse; gap: 4px; }
                .review-form .review-stars input { position: absolute; opacity: 0; pointer-events: none; }
                .review-form .review-stars label { cursor: pointer; margin: 0; }
                .review-form .review-star--input { width: 26px; height: 26px; fill: #E0E0E0; transition: fill .12s ease, transform .12s ease; }
                .review-form .review-stars label:hover .review-star--input,
                .review-form .review-stars label:hover ~ label .review-star--input { fill: #D4AF37; }
                .review-form .review-stars input:checked ~ label .review-star--input { fill: #D4AF37; }
                .review-form .review-stars input:focus-visible + label .review-star--input { outline: 2px solid #D4AF37; outline-offset: 2px; }
              </style>
              <script>
                (function() {
                  var wrap = document.querySelector('.review-form .review-stars');
                  if (!wrap) return;
                  var label = document.getElementById('ratingLabel');
                  wrap.addEventListener('change', function(e) {
                    if (label && e.target && e.target.value) label.textContent = e.target.value + '/5';
                  });
                })();
              </script>
            @else
              <div class="alert alert-light" style="border:1px solid #eee;border-radius:12px;font-size:13.5px;">
                Hanya pembeli yang sudah menerima produk ini yang bisa memberi ulasan.
              </div>
            @endif
          @else
            <p style="font-size:13.5px;"><a href="{{ route('login') }}" style="font-weight:700;color:#9c7c2a;">Masuk</a> untuk menilai produk yang sudah Anda beli.</p>
          @endauth
          <div class="product-reviews">
            @forelse ($product->reviews->sortByDesc('created_at') as $review)
              <div class="product-review-item">
                <div class="product-review-avatar">{{ strtoupper(mb_substr($review->name, 0, 1)) }}</div>
                <div class="product-review-body">
                  <div class="product-review-head">
                    <strong>{{ $review->name }}</strong>
                    @if($review->user_id)<span class="badge" style="background:#dcf5e3;color:#146c43;font-size:10px;">Pembeli terverifikasi</span>@endif
                    <span class="product-review-date">{{ $review->created_at->format('d M Y') }}</span>
                  </div>
                  <div class="reviews-group product-review-stars">
                    @for ($i = 0; $i < 5; $i++)
                      <svg class="review-star {{ $i < $review->rating ? '' : 'review-star--empty' }}" viewBox="0 0 9 9"><use href="#icon_star" /></svg>
                    @endfor
                  </div>
                  <p class="product-review-text">{{ $review->review }}</p>
                </div>
              </div>
            @empty
              <p class="text-secondary mb-0">Belum ada ulasan untuk produk ini.</p>
            @endforelse
          </div>
        </div>
      </div>
    </div>

    {{-- Produk terkait --}}
    @if($related && $related->count() > 0)
      <section class="pd-related">
        <h2 class="pd-related__title">Produk Terkait</h2>
        <div class="pd-related__grid">
          @foreach($related as $rel)
            @php
              $relSale = $rel->sale_price && $rel->sale_price < $rel->regular_price;
              $relPrice = $relSale ? $rel->sale_price : $rel->regular_price;
            @endphp
            <a class="rel-card" href="{{ route('shop.product.details', $rel->slug) }}">
              <img src="{{ asset('storage/products/' . $rel->image) }}" alt="{{ $rel->name }}" loading="lazy" decoding="async">
              <div class="rel-card__body">
                <p class="rel-card__name">{{ $rel->name }}</p>
                <p class="rel-card__price">
                  @if($relSale)<s>Rp {{ number_format($rel->regular_price, 0, ',', '.') }}</s>@endif
                  <span style="white-space:nowrap;">Rp {{ number_format($relPrice, 0, ',', '.') }}</span>
                </p>
              </div>
            </a>
          @endforeach
        </div>
      </section>
    @endif

  </div>
</main>

{{-- Sticky bar mobile --}}
<div class="pd-stickybar" id="pdStickyBar">
  <div class="pd-stickybar__info">
    <span class="pd-stickybar__label">{{ $product->name }}</span>
    <span class="pd-stickybar__price">Rp {{ number_format($activePrice, 0, ',', '.') }}</span>
  </div>
  @if(Cart::instance('cart')->content()->where('id', $product->id)->count() > 0)
    <button type="button" class="pd-stickybar__cta" onclick="window.location.href='{{ route('cart.index') }}'">Lihat Keranjang</button>
  @elseif($outOfStock)
    <button type="button" class="pd-stickybar__cta" disabled>Stok Habis</button>
  @else
    <button type="button" class="pd-stickybar__cta" onclick="stickyAddToCart()">Masukkan Keranjang</button>
  @endif
</div>

<script>
    var galleryThumbs = Array.prototype.slice.call(document.querySelectorAll('.thumb-img'));
    var galleryIndex = 0;

    function showGalleryImage(index) {
        if (!galleryThumbs.length) return;
        galleryIndex = (index + galleryThumbs.length) % galleryThumbs.length;

        var main = document.getElementById('mainProductImage');
        var src = galleryThumbs[galleryIndex].getAttribute('src');

        main.classList.add('is-fading');
        setTimeout(function() {
            main.src = src;
            main.classList.remove('is-fading');
        }, 160);

        galleryThumbs.forEach(function(img, i) {
            img.classList.toggle('active', i === galleryIndex);
        });

        var counter = document.getElementById('galleryCurrent');
        if (counter) counter.textContent = galleryIndex + 1;
    }

    function moveGalleryImage(step) {
        showGalleryImage(galleryIndex + step);
    }

    function changeProductImage(element) {
        showGalleryImage(galleryThumbs.indexOf(element));
    }

    /* Pilihan warna dinamis: ganti label, hidden input, dan foto utama */
    function selectProductColor(element) {
        var dots = Array.prototype.slice.call(document.querySelectorAll('.product-color-dot'));
        dots.forEach(function(dot) { dot.classList.remove('active'); });
        element.classList.add('active');

        var colorName = element.getAttribute('data-color');
        var label = document.getElementById('selectedColorName');
        if (label) label.textContent = colorName;

        var input = document.getElementById('selectedColorInput');
        if (input) input.value = colorName;

        var colorImage = element.getAttribute('data-image');
        if (colorImage) {
            var main = document.getElementById('mainProductImage');
            main.classList.add('is-fading');
            setTimeout(function() {
                main.src = colorImage;
                main.classList.remove('is-fading');
            }, 160);
            galleryThumbs.forEach(function(img) { img.classList.remove('active'); });
        }
    }

    /* Pilihan ukuran: ganti label + hidden input */
    function selectProductSize(element) {
        var chips = Array.prototype.slice.call(document.querySelectorAll('.size-chip'));
        chips.forEach(function(chip) { chip.classList.remove('active'); });
        element.classList.add('active');

        var sizeName = element.getAttribute('data-size');
        var label = document.getElementById('selectedSizeName');
        if (label) label.textContent = sizeName;

        var input = document.getElementById('selectedSizeInput');
        if (input) input.value = sizeName;
    }

    /* Sticky bar mobile: muncul setelah scroll, tombol submit form add-to-cart */
    (function() {
        var bar = document.getElementById('pdStickyBar');
        if (!bar) return;

        function toggleBar() {
            if (window.scrollY > 320) {
                bar.classList.add('show');
            } else {
                bar.classList.remove('show');
            }
        }
        window.addEventListener('scroll', toggleBar, { passive: true });
        toggleBar();
    })();

    function stickyAddToCart() {
        var form = document.forms['addtocart-form'];
        if (form) {
            form.submit();
            return;
        }
        var fallback = document.querySelector('.btn-addtocart');
        if (fallback) {
            fallback.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
</script>
@endsection
