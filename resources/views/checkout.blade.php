@extends('layouts.app')

@section('content')
<style>
  /* Gaya polos selaras halaman keranjang: tanpa card/box, background putih */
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
  .co-card h3 { font-size: 16px; font-weight: 800; color: #141414; margin: 0 0 14px; text-transform: uppercase; letter-spacing: .3px; padding-bottom: 14px; border-bottom: 1px solid #e0e0e0; }

  .addr-box { border: none; background: transparent; border-radius: 0; padding: 0; font-size: 13.5px; color: #4A4A4A; line-height: 1.7; }
  .addr-box strong { color: #141414; }
  .addr-box .nm { font-size: 15px; font-weight: 800; color: #141414; margin-bottom: 4px; }

  .co-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .co-form-grid .full { grid-column: 1 / -1; }
  @media (max-width: 640px) { .co-form-grid { grid-template-columns: 1fr; } }
  .co-field label { display: block; font-size: 12.5px; font-weight: 700; color: #141414; margin-bottom: 6px; }
  .co-field label .req { color: #c00; font-weight: 800; }
  .req-note { font-size: 12.5px; color: #777; margin: 0 0 14px; }
  .req-note .req { color: #c00; font-weight: 800; }
  .co-field input, .co-field textarea { width: 100%; border: 1px solid #ddd; border-radius: 0; padding: 11px 13px; font-size: 13.5px; outline: none; background: #fff; color: #141414; box-sizing: border-box; }
  .co-field input:focus, .co-field textarea:focus { border-color: #141414; box-shadow: none; }
  .co-field textarea { resize: vertical; }

  .cart-alert { padding: 12px 16px; font-size: 13.5px; font-weight: 600; margin-bottom: 14px; border: 1px solid; }
  .cart-alert.err { background: #fdf1f1; border-color: #eab5b5; color: #b02a37; }
  .cart-alert.ok { background: #f0f9f4; border-color: #9ed8b8; color: #146c43; }
  .cart-alert ul { margin: 0; padding-left: 18px; font-weight: 500; }
  .co-field .field-err { display: block; font-size: 12px; font-weight: 700; color: #b02a37; margin-top: 5px; }
  .co-field input.is-invalid, .co-field textarea.is-invalid { border-color: #b02a37; }

  .co-item { display: flex; gap: 14px; padding: 13px 0; border-bottom: 1px solid #eee; }
  .co-item:last-child { border-bottom: none; }
  .co-item img { width: 64px; height: 78px; border-radius: 8px; object-fit: cover; background: #f5f5f5; flex-shrink: 0; }
  .co-item .nm { font-size: 13.5px; font-weight: 700; color: #141414; margin: 0 0 5px; line-height: 1.4; }
  .co-item .vr { display: inline-block; font-size: 12px; font-weight: 400; color: #555; background: transparent; border: none; padding: 0; border-radius: 0; margin-bottom: 5px; }
  .co-item .qt { font-size: 12px; color: #8a8378; }
  .co-item .lt { margin-left: auto; font-size: 13.5px; font-weight: 800; color: #141414; white-space: nowrap; }

  .summary-card { background: transparent; border: 1px solid #141414; border-radius: 0; padding: 28px; box-shadow: none; position: static; }
  .summary-card h3 { font-size: 17px; font-weight: 800; margin: 0 0 6px; color: #141414; text-transform: uppercase; letter-spacing: .4px; }
  .sum-head { display: flex; justify-content: space-between; align-items: center; font-size: 13.5px; font-weight: 700; text-transform: uppercase; color: #141414; padding: 14px 0; border-bottom: 1px solid #eee; }
  .sum-item { display: flex; justify-content: space-between; gap: 14px; padding: 14px 0; border-bottom: 1px solid #eee; }
  .sum-item .inm { font-size: 13.5px; color: #555; line-height: 1.5; }
  .sum-item .inm .qq { display: block; font-size: 12.5px; color: #8a8378; margin-top: 2px; }
  .sum-item .ilt { font-size: 13.5px; color: #777; white-space: nowrap; }
  .summary-row { display: flex; justify-content: space-between; align-items: center; font-size: 13.5px; padding: 13px 0; border-bottom: 1px solid #eee; color: #141414; }
  .summary-row span:first-child { font-weight: 700; text-transform: uppercase; }
  .summary-row.total { border-bottom: none; padding-top: 16px; }
  .summary-row.total span:last-child { font-weight: 800; font-size: 16px; }
  .free-badge { background: transparent; color: #146c43; font-size: 12px; font-weight: 700; padding: 0; border-radius: 0; }

  .btn-checkout-main { width: 100%; background: #141414; color: #fff; border: none; border-radius: 0; padding: 16px; font-size: 14.5px; font-weight: 800; letter-spacing: .4px; text-transform: uppercase; cursor: pointer; margin-top: 14px; display: flex; align-items: center; justify-content: center; gap: 9px; text-decoration: none; transition: .18s; box-sizing: border-box; }
  .btn-checkout-main:hover { background: #000; color: #fff; }
  .btn-shop-again { width: 100%; background: #fff; color: #141414; border: 1px solid #ddd; border-radius: 0; padding: 12px; font-size: 13.5px; font-weight: 700; cursor: pointer; margin-top: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; box-sizing: border-box; }
  .btn-shop-again:hover { border-color: #141414; background: #fff; }

  @media (max-width: 640px) {
    .cart-head h1 { font-size: 22px; }
    .co-card { padding: 0; }
    .summary-card { position: static; }
  }

  /* Checkout refresh */
  .cart-page { background: #f2f4f6; min-height: 70vh; }
  .cart-wrap { width: min(calc(100% - 72px), 1180px); max-width: none; box-sizing: border-box; padding: 18px 0 42px; }
  .cart-head { margin-bottom: 10px; }
  .cart-head h1 { font-size: 20px; letter-spacing: -.3px; text-transform: none; }
  .cart-head h1 small { display: inline; margin-left: 7px; font-size: 12px; color: #777; }
  .cart-grid { display: grid; grid-template-columns: minmax(0, 1fr) 304px; gap: 18px; align-items: start; }
  .co-card, .summary-card { background: #f8fafc; border: 1px solid #e7ebef; border-radius: 8px; padding: 18px; margin-bottom: 12px; box-shadow: none; }
  .co-card h3, .summary-card h3 { color: #202734; font-size: 16px; font-weight: 700; letter-spacing: -.15px; text-transform: none; border-bottom: 1px solid #e8edf2; padding-bottom: 12px; margin-bottom: 15px; }
  .co-form-grid { gap: 16px; }
  .co-field label { font-size: 13px; font-weight: 650; margin-bottom: 7px; color: #373733; }
  .co-field input:not([type=radio]):not([type=checkbox]), .co-field textarea, .co-field select,
  #courier, #shipping_quote { width: 100%; min-height: 46px; border: 1px solid #deded8; border-radius: 8px; padding: 11px 13px; color: #252522; background-color: #fff; font: inherit; font-size: 14px; box-shadow: none; transition: border-color .16s, box-shadow .16s; }
  .co-field textarea { min-height: 94px; }
  .co-field input:not([type=radio]):not([type=checkbox]):focus, .co-field textarea:focus, .co-field select:focus,
  #courier:focus, #shipping_quote:focus { border-color: #b99522; outline: 0; box-shadow: 0 0 0 3px rgba(212,175,55,.15); }
  .co-field input[type=radio], .co-field input[type=checkbox] { width: 17px; height: 17px; margin: 0 8px 0 0; accent-color: #a98517; vertical-align: middle; }
  .co-card #saved_address_list { gap: 10px; margin-bottom: 20px; }
  .co-card #saved_address_list > label { display: block; position: relative; border: 1px solid #e1e6eb !important; border-radius: 6px; padding: 12px 14px !important; margin: 0; background: #fff; line-height: 1.5; transition: border-color .16s, background .16s; }
  .co-card #saved_address_list > label:has(input:checked) { border-color: #d4af37 !important; background: #fffdf6; box-shadow: inset 3px 0 #d4af37; }
  .co-card #saved_address_list > label > div { margin: 5px 0 0 27px; color: #77766f; font-size: 13px; }
  .co-card #saved_address_list > label small { display: inline-block; margin: 7px 0 0 27px; color: #927319; font-size: 11px; font-weight: 700; }
  .co-card #saved_address_list strong { color: #282824; font-size: 14px; }
  .req-note { margin: 0 0 15px; color: #797871; font-size: 13px; }
  .co-form-grid small, #rates_message { display: block; margin-top: 7px; color: #77766f; line-height: 1.5; font-size: 12px; }
  .cart-alert { border-radius: 9px; padding: 13px 15px; }
  .cart-alert ul { margin-top: 5px; }
  .co-steps { gap: 10px; margin: 0 0 15px; padding: 10px 14px; border: 1px solid #e5e9ee; border-radius: 7px; background: #f8fafc; }
  .co-steps .cs-head { gap: 8px; align-items: center; }
  .co-steps .cs-num { display: inline-grid; place-items: center; width: 24px; height: 24px; border-radius: 50%; background: #e8edf2; color: #77808b !important; font-size: 10px; }
  .co-steps .cs-title { font-size: 12px; letter-spacing: .1px; text-transform: none; color: #7b8490 !important; }
  .co-steps .cs-item.active .cs-num, .co-steps .cs-item.done .cs-num { background: #d4af37; color: #fff !important; }
  .co-steps .cs-item.active .cs-title, .co-steps .cs-item.done .cs-title { color: #272721 !important; }
  .co-steps .cs-sub { display: none; }
  .co-steps .cs-line { display: none; }
  .summary-card { position: sticky; top: 20px; padding: 18px; }
  .summary-card h3 { margin-bottom: 8px; }
  .sum-head { padding: 12px 0; font-size: 11px; color: #777; letter-spacing: .4px; }
  .sum-item { gap: 8px 10px; padding: 12px 0; flex-wrap: wrap; }
  .sum-item .product-thumb { width: 100%; height: 96px; flex: 0 0 100%; border-radius: 5px; object-fit: cover; background: #eef1f4; }
  .sum-item .item-info { min-width: 0; flex: 1; }
  .sum-item .inm { color: #34342f; font-size: 13px; }
  .sum-item .ilt { color: #34342f; font-size: 13px; font-weight: 650; }
  .summary-row { padding: 9px 0; border-bottom: 0; font-size: 12px; color: #646b73; }
  .summary-row span:first-child { color: #64635d; font-weight: 500; text-transform: none; }
  .summary-row.total { margin-top: 7px; padding-top: 16px; border-top: 1px solid #e9e8e2; }
  .summary-row.total span:first-child { color: #292924; font-size: 14px; font-weight: 700; }
  .summary-row.total span:last-child { color: #303946; font-size: 19px; }
  .btn-checkout-main { min-height: 44px; margin-top: 12px; border-radius: 5px; background: #d4af37; font-size: 13px; letter-spacing: .1px; text-transform: none; }
  .btn-checkout-main:hover { background: #bd9824; }
  .btn-shop-again { min-height: 44px; border-radius: 8px; border-color: #e2e1db; font-size: 13px; text-transform: none; }
  #region_fields, #new_address_details { margin-top: 8px; }
  .shipping-method-section { margin-top: 17px; padding-top: 16px; border-top: 1px solid #e8edf2; }
  .shipping-method-section h3 { margin-bottom: 13px; padding: 0; border: 0; }
  .payment-method-section { margin-top: 17px; padding-top: 16px; border-top: 1px solid #e8edf2; }
  .payment-method-section h3 { margin-bottom: 11px; padding: 0; border: 0; }
  .payment-choice { display: flex; align-items: flex-start; gap: 10px; padding: 12px; margin: 8px 0; border: 1px solid #e1e6eb; border-radius: 6px; background: #fff; cursor: pointer; }
  .payment-choice:has(input:checked) { border-color: #d4af37; background: #fffdf6; }
  .payment-choice input[type=radio] { flex: 0 0 17px; margin-top: 2px; }
  .payment-choice strong { display: block; color: #303946; font-size: 13px; }
  .payment-choice small { display: block; margin-top: 3px; color: #7b8490; font-size: 11px; }
  .checkout-actions { display: flex; justify-content: flex-end; align-items: center; gap: 12px; padding: 2px 2px 0; }
  .checkout-actions .btn-checkout-main { width: auto; min-width: 190px; margin: 0; padding: 12px 20px; }
  .checkout-back { color: #707985; font-size: 13px; font-weight: 600; text-decoration: none; }
  .checkout-back:hover { color: #292f38; text-decoration: underline; }
  #legacy_address_hint { margin: 10px 0; color: #8c6d12; }
  @media (min-width: 861px) and (max-width: 1100px) { .cart-grid { grid-template-columns: minmax(0, 1fr) 310px; gap: 14px; } .summary-card { top: 14px; } }
  @media (max-width: 700px) {
    .cart-wrap { width: calc(100% - 24px); padding: 18px 0 36px; }
    .cart-grid { grid-template-columns: 1fr; gap: 4px; }
    .co-card, .summary-card { padding: 18px; border-radius: 12px; }
    .summary-card { position: static; }
    .co-steps { padding: 12px; gap: 8px; }
    .co-steps .cs-title { font-size: 10px; }
    .checkout-actions { justify-content: space-between; }
    .checkout-actions .btn-checkout-main { min-width: 0; flex: 1; }
  }
  @media (min-width: 701px) and (max-width: 860px) {
    .cart-grid { grid-template-columns: minmax(0, 1fr) 304px; gap: 14px; }
    .co-card, .summary-card { padding: 14px; }
    .summary-card { position: static; }
  }
</style>

<main class="cart-page pt-90">
  <div class="cart-wrap">
    @php
      $cartItems = Cart::instance('cart')->content();
      $cartQty = $cartItems->sum('qty');
      $subtotal = 0;
      foreach ($cartItems as $it) { $subtotal += $it->price * $it->qty; }
      $total = $subtotal;
    @endphp

    <div class="cart-head">
      <h1>Pengiriman <small>{{ $cartQty }} barang di keranjang</small></h1>
    </div>

    @include('partials.checkout-steps', ['step' => 2])

    <form id="checkout_form" method="POST" action="{{ route('cart.place.an.order') }}">
      @csrf
      <div class="cart-grid">
        <div>
          <div class="co-card">
            <h3>Detail Pengiriman</h3>
            @if(session('error'))<div class="cart-alert err">{{ session('error') }}</div>@endif
            @if($errors->any())<div class="cart-alert err"><strong>Mohon lengkapi data berikut:</strong><ul>@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>@endif
            @php
              $defaultAddress = $addresses->firstWhere('isdefault', 1) ?? $addresses->first();
              $selectedAddressChoice = old('address_choice', $defaultAddress?->id ?? 'new');
            @endphp
            @if($addresses->isNotEmpty())
              <p class="req-note">Pilih alamat tersimpan atau tambahkan alamat baru.</p>
              <div class="co-form-grid" id="saved_address_list">
                @foreach($addresses as $saved)
                  <label class="co-field full" style="border:1px solid #ddd;padding:12px;cursor:pointer">
                    <input type="radio" name="address_choice" value="{{ $saved->id }}" class="address-choice" data-address="{{ $saved->id }}" data-province-code="{{ $saved->province_code }}" data-province-name="{{ $saved->state }}" data-regency-code="{{ $saved->regency_code }}" data-regency-name="{{ $saved->city }}" data-district-code="{{ $saved->district_code }}" data-district-name="{{ trim(explode(',', $saved->locality)[0]) }}" data-village-code="{{ $saved->village_code }}" data-village-name="{{ $saved->village_name ?: trim(explode(',', $saved->locality)[1] ?? '') }}" {{ (string) $selectedAddressChoice === (string) $saved->id ? 'checked' : '' }}>
                    <strong>{{ $saved->name }}</strong> · {{ $saved->phone }}
                    <div>{{ $saved->address }}, {{ $saved->locality }}, {{ $saved->city }}, {{ $saved->state }} {{ $saved->zip }}</div>
                    @if($saved->isdefault)<small>Alamat utama</small>@endif
                    @if(!$saved->province_code)<small> · Pilih wilayah alamat ini sekali untuk mengaktifkan ongkir otomatis</small>@endif
                  </label>
                @endforeach
                <label class="co-field full" style="border:1px solid #ddd;padding:12px;cursor:pointer">
                  <input type="radio" name="address_choice" value="new" class="address-choice" {{ (string) $selectedAddressChoice === 'new' ? 'checked' : '' }}>
                  <strong>+ Tambah alamat baru</strong>
                </label>
              </div>
            @else
              <input type="hidden" name="address_choice" value="new">
            @endif
            <input type="hidden" name="province_code" id="province_code">
            <input type="hidden" name="province_name" id="province_name">
            <input type="hidden" name="regency_code" id="regency_code">
            <input type="hidden" name="regency_name" id="regency_name">
            <input type="hidden" name="district_code" id="district_code">
            <input type="hidden" name="district_name" id="district_name">
            <input type="hidden" name="village_code" id="village_code">
            <input type="hidden" name="village_name" id="village_name">
            <div id="region_fields">
              <p class="req-note">Tanda <span class="req">*</span> wajib diisi.</p>
              <div class="co-form-grid">
                <div class="co-field full">
                  <label>Provinsi <span class="req">*</span></label>
                  <select id="province_select" class="form-control" required><option value="">Pilih provinsi</option></select>
                </div>
                <div class="co-field"><label>Kabupaten / Kota <span class="req">*</span></label><select id="regency_select" class="form-control" required disabled><option value="">Pilih kabupaten / kota</option></select></div>
                <div class="co-field"><label>Kecamatan <span class="req">*</span></label><select id="district_select" class="form-control" required disabled><option value="">Pilih kecamatan</option></select></div>
                <div class="co-field full"><label>Kelurahan / Desa <span class="req">*</span></label><select id="village_select" class="form-control" required disabled><option value="">Pilih kelurahan / desa</option></select><small>Tarif ongkir akan dihitung otomatis setelah wilayah dipilih.</small></div>
              </div>
            </div>
            <small id="legacy_address_hint" hidden>Pilih ulang wilayah alamat tersimpan ini agar tarif ongkir dapat dihitung.</small>
            <div id="new_address_details">
              <div class="co-form-grid">
                <div class="co-field">
                  <label>Nama Penerima <span class="req">*</span></label>
                  <input type="text" name="name" value="{{ old('name', $address->name ?? '') }}" class="{{ $errors->has('name') ? 'is-invalid' : '' }}" required>
                  @error('name')<span class="field-err">{{ $message }}</span>@enderror
                </div>
                <div class="co-field">
                  <label>No. HP <span class="req">*</span></label>
                  <input type="text" name="phone" value="{{ old('phone', $address->phone ?? '') }}" class="{{ $errors->has('phone') ? 'is-invalid' : '' }}" required>
                  @error('phone')<span class="field-err">{{ $message }}</span>@enderror
                </div>
                <div class="co-field full">
                  <label>Alamat Lengkap <span class="req">*</span></label>
                  <textarea name="address" rows="3" class="{{ $errors->has('address') ? 'is-invalid' : '' }}" required>{{ old('address', $address->address ?? '') }}</textarea>
                  @error('address')<span class="field-err">{{ $message }}</span>@enderror
                </div>
                <div class="co-field full">
                  <label>Patokan <span style="font-weight:400;color:#8a8378;">(boleh kosong)</span></label>
                  <input type="text" name="landmark" value="{{ old('landmark', $address->landmark ?? '') }}">
                  @error('landmark')<span class="field-err">{{ $message }}</span>@enderror
                </div>
                <div class="co-field full"><label style="display:flex;align-items:center;gap:8px;font-weight:500"><input type="checkbox" name="set_default" value="1"> Jadikan alamat utama</label></div>
              </div>
          </div>

          <div class="shipping-method-section">
            <h3>Pilih Pengiriman</h3>
            <div class="co-field"><label>Kurir</label><select id="courier" class="form-control"><option value="jne">JNE</option><option value="pos">POS Indonesia</option><option value="tiki">TIKI</option><option value="jnt">J&T</option><option value="sicepat">SiCepat</option></select><select name="shipping_quote" id="shipping_quote" class="form-control" required><option value="">Pilih alamat tujuan untuk melihat tarif otomatis</option></select><small id="rates_message"></small></div>
          </div>

          <div class="payment-method-section">
            <h3>Metode Pembayaran</h3>
            <input type="hidden" name="payment_method" id="payment_method" value="{{ old('payment_method', 'midtrans') }}">
            <label class="payment-choice">
              <input type="radio" name="payment_method_choice" value="midtrans" {{ old('payment_method', 'midtrans') === 'midtrans' ? 'checked' : '' }}>
              <span><strong>Bayar online</strong><small>Kartu, transfer bank, e-wallet, atau QRIS melalui Midtrans</small></span>
            </label>
            <label class="payment-choice">
              <input type="radio" name="payment_method_choice" value="cod" {{ old('payment_method') === 'cod' ? 'checked' : '' }}>
              <span><strong>COD — Bayar saat barang diterima</strong><small>Siapkan pembayaran tunai untuk kurir saat pesanan tiba</small></span>
            </label>
          </div>

          <a href="{{ route('cart.index') }}" style="display:inline-flex;align-items:center;gap:8px;font-weight:700;font-size:13.5px;color:#141414;text-decoration:none;margin-top:4px;">← Kembali ke Keranjang</a>
          <div class="checkout-actions">
            <button type="submit" class="btn-checkout-main" id="place_order_button">Lanjut ke pembayaran</button>
          </div>
        </div>
        </div>

        <div>
          <div class="summary-card">
            <h3>Pesanan Kamu</h3>
            <div class="sum-head"><span>Produk</span><span>Subtotal</span></div>
            @foreach ($cartItems as $item)
              @php
                $summaryImage = $item->options->image ?? ($item->model->image ?? null);
                $summaryImageUrl = $summaryImage ? asset('storage/products/'.$summaryImage) : asset('images/no-image.svg');
              @endphp
              <div class="sum-item">
                <img class="product-thumb" src="{{ $summaryImageUrl }}" alt="{{ $item->name }}" onerror="this.src='{{ asset('images/no-image.svg') }}'">
                <div class="inm item-info">
                  {{ $item->name }}
                  @if(($item->options->color ?? null) || ($item->options->size ?? null))
                    <span class="qq">{{ $item->options->color ?? '' }}{{ $item->options->size ? ', Size ' . $item->options->size : '' }}</span>
                  @endif
                  <span class="qq">Jumlah : {{ $item->qty }} pcs</span>
                </div>
                <div class="ilt">Rp{{ number_format($item->price * $item->qty, 0, ',', '.') }}</div>
              </div>
            @endforeach
            <div class="summary-row"><span>Subtotal</span><span>Rp{{ number_format($subtotal, 0, ',', '.') }}</span></div>
            <div class="summary-row"><span>Pengiriman</span><span id="shipping_display">Pilih layanan</span></div>
            <div class="summary-row total"><span>Total</span><span id="grand_total">Rp{{ number_format($total, 0, ',', '.') }}</span></div>
          </div>
        </div>
      </div>
    </form>
  </div>
</main>
<script>
const rates=document.getElementById('shipping_quote'), rateMessage=document.getElementById('rates_message');
const regions={province:document.getElementById('province_select'),regency:document.getElementById('regency_select'),district:document.getElementById('district_select'),village:document.getElementById('village_select')};
const hiddenRegion=['province_code','province_name','regency_code','regency_name','district_code','district_name','village_code','village_name'];
let currentRegion=null, selectedAddress=null, chooseRun=0;
const fillTokens=new WeakMap();
async function fillSelect(select,url,placeholder){
  const token=(fillTokens.get(select)||0)+1;fillTokens.set(select,token);
  select.disabled=true;
  let data;
  try{
    const r=await fetch(url,{headers:{'Accept':'application/json'}});
    data=await r.json();
    if(!r.ok)throw new Error(data.message||'Data wilayah tidak dapat dimuat');
  }catch(e){
    if(fillTokens.get(select)===token){select.innerHTML=`<option value="">${placeholder}</option>`;select.disabled=true}
    throw e;
  }
  if(fillTokens.get(select)!==token)return;
  select.innerHTML=`<option value="">${placeholder}</option>`;
  data.forEach(x=>{const option=document.createElement('option');option.value=x.code;option.textContent=x.name;option.dataset.name=x.name;select.appendChild(option)});
  select.disabled=false;
}
function selectedName(select){return select.selectedOptions[0]?.dataset.name||''}
function setRegion(region){currentRegion=region;hiddenRegion.forEach(k=>document.getElementById(k).value=region?.[k]||'')}
function resetRates(){rates.innerHTML='<option value="">Pilih layanan pengiriman</option>';rateMessage.textContent='';document.getElementById('shipping_display').textContent='Pilih alamat';document.getElementById('grand_total').textContent='Rp{{ number_format($subtotal, 0, ',', '.') }}'}
async function fetchProvinces(){await fillSelect(regions.province,'{{ route('regions.provinces') }}','Pilih provinsi')}
fetchProvinces().catch(e=>rateMessage.textContent=e.message);
async function loadChildrenForSaved(region){
  await fetchProvinces(); regions.province.value=region.province_code;
  await fillSelect(regions.regency,`/api/wilayah/regencies/${region.province_code}`,'Pilih kabupaten / kota');regions.regency.value=region.regency_code;
  await fillSelect(regions.district,`/api/wilayah/districts/${region.regency_code}`,'Pilih kecamatan');regions.district.value=region.district_code;
  await fillSelect(regions.village,`/api/wilayah/villages/${region.district_code}`,'Pilih kelurahan / desa');regions.village.value=region.village_code;
}
function resetRegionSelectors(){Object.values(regions).forEach((s,i)=>{fillTokens.set(s,(fillTokens.get(s)||0)+1);s.innerHTML=`<option value="">${['Pilih provinsi','Pilih kabupaten / kota','Pilih kecamatan','Pilih kelurahan / desa'][i]}</option>`;s.disabled=i!==0;s.value=''})}
const legacyHintEl=document.getElementById('legacy_address_hint');
function normRegion(s){return (s||'').toLowerCase().replace(/^(kabupaten|kab\.?)\s+/,'').replace(/[^a-z0-9]+/g,'')}
function matchOption(select,name){const sn=normRegion(name);if(!sn)return null;const opts=Array.from(select.options).slice(1);const exact=opts.filter(o=>normRegion(o.textContent)===sn);if(exact.length===1)return exact[0];if(sn.length>=3){const fuzzy=opts.filter(o=>{const on=normRegion(o.textContent);return on.endsWith(sn)||on.startsWith(sn)});if(fuzzy.length===1)return fuzzy[0]}return null}
async function autoResolveRegion(choice,run){
  const pName=choice.dataset.provinceName,rName=choice.dataset.regencyName,dName=choice.dataset.districtName,vName=choice.dataset.villageName;
  if(!pName||!rName||!dName)return null;
  await fetchProvinces();if(run!==chooseRun)return null;
  const p=matchOption(regions.province,pName);if(!p)return null;
  regions.province.value=p.value;
  await fillSelect(regions.regency,`/api/wilayah/regencies/${p.value}`,'Pilih kabupaten / kota');if(run!==chooseRun)return null;
  const r=matchOption(regions.regency,rName);if(!r)return null;
  regions.regency.value=r.value;
  await fillSelect(regions.district,`/api/wilayah/districts/${r.value}`,'Pilih kecamatan');if(run!==chooseRun)return null;
  const d=matchOption(regions.district,dName);if(!d)return null;
  regions.district.value=d.value;
  const region={province_code:p.value,province_name:p.dataset.name,regency_code:r.value,regency_name:r.dataset.name,district_code:d.value,district_name:d.dataset.name,village_code:'',village_name:''};
  if(vName){
    await fillSelect(regions.village,`/api/wilayah/villages/${d.value}`,'Pilih kelurahan / desa');if(run!==chooseRun)return null;
    const v=matchOption(regions.village,vName);
    if(v){regions.village.value=v.value;region.village_code=v.value;region.village_name=v.dataset.name}
  }else{regions.village.disabled=false}
  return {region,complete:!!region.village_code}
}
function persistAddressRegion(){
  if(!selectedAddress||!currentRegion||!currentRegion.village_code)return;
  const region={...currentRegion};
  fetch('{{ route('cart.address.region') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:JSON.stringify({address_choice:selectedAddress.value,...region})})
    .then(r=>r.ok?r.json():null)
    .then(data=>{if(data&&data.success)markAddressRegionSaved(region)})
    .catch(()=>{});
}
function markAddressRegionSaved(region){
  const radio=document.querySelector('.address-choice[value="'+selectedAddress.value+'"]');
  if(radio){radio.dataset.provinceCode=region.province_code;radio.dataset.provinceName=region.province_name;radio.dataset.regencyCode=region.regency_code;radio.dataset.regencyName=region.regency_name;radio.dataset.districtCode=region.district_code;radio.dataset.districtName=region.district_name;radio.dataset.villageCode=region.village_code;radio.dataset.villageName=region.village_name}
  if(legacyHintEl){legacyHintEl.hidden=false;legacyHintEl.textContent='Wilayah tersimpan — tidak akan diminta lagi.'}
}
async function chooseAddress(choice){
  const run=++chooseRun;
  const fields=document.getElementById('new_address_details'), regionFields=document.getElementById('region_fields'), legacyHint=document.getElementById('legacy_address_hint');
  const isNew=choice.value==='new';
  fields.hidden=!isNew;fields.querySelectorAll('input,textarea').forEach(input=>input.disabled=!isNew);
  selectedAddress=isNew?null:choice;
  const hasRegion=!isNew&&choice.dataset.provinceCode&&choice.dataset.regencyCode&&choice.dataset.districtCode&&choice.dataset.villageCode;
  regionFields.hidden=hasRegion;Object.values(regions).forEach(s=>s.disabled=hasRegion||s.disabled);
  legacyHint.hidden=isNew||hasRegion;
  resetRates();
  if(isNew){setRegion(null);resetRegionSelectors();try{await fetchProvinces()}catch(e){rateMessage.textContent=e.message}return}
  if(!hasRegion){
    setRegion(null);resetRegionSelectors();
    try{
      const auto=await autoResolveRegion(choice,run);
      if(run!==chooseRun)return;
      if(auto&&auto.complete){
        regionFields.hidden=true;legacyHint.hidden=true;
        Object.values(regions).forEach(s=>s.disabled=true);
        setRegion(auto.region);persistAddressRegion();await loadRates();
        return;
      }
      if(auto){
        regionFields.hidden=false;legacyHint.hidden=false;
        legacyHint.textContent='Wilayah terisi otomatis — pilih kelurahan sekali untuk mengaktifkan ongkir.';
        regions.village.disabled=false;
        return;
      }
    }catch(e){if(run!==chooseRun)return;rateMessage.textContent=e.message}
    if(run!==chooseRun)return;
    resetRegionSelectors();
    try{await fetchProvinces()}catch(e){rateMessage.textContent=e.message}
    return;
  }
  const region={province_code:choice.dataset.provinceCode,province_name:choice.dataset.provinceName,regency_code:choice.dataset.regencyCode,regency_name:choice.dataset.regencyName,district_code:choice.dataset.districtCode,district_name:choice.dataset.districtName,village_code:choice.dataset.villageCode,village_name:choice.dataset.villageName};
  setRegion(region);try{await loadChildrenForSaved(region);if(run!==chooseRun)return;await loadRates()}catch(e){if(run!==chooseRun)return;rateMessage.textContent=e.message}
}
document.querySelectorAll('.address-choice').forEach(choice=>choice.addEventListener('change',()=>chooseAddress(choice)));
const initialChoice=document.querySelector('.address-choice:checked');if(initialChoice)chooseAddress(initialChoice);else{document.getElementById('region_fields').hidden=false;document.getElementById('new_address_details').hidden=false;document.getElementById('new_address_details').querySelectorAll('input,textarea').forEach(i=>i.disabled=false)}
regions.province.onchange=async()=>{chooseRun++;document.getElementById('regency_name').value='';document.getElementById('district_name').value='';document.getElementById('village_name').value='';setRegion(null);resetRates();regions.regency.innerHTML='<option value="">Pilih kabupaten / kota</option>';regions.regency.disabled=true;regions.district.innerHTML='<option value="">Pilih kecamatan</option>';regions.district.disabled=true;regions.village.innerHTML='<option value="">Pilih kelurahan / desa</option>';regions.village.disabled=true;try{if(regions.province.value)await fillSelect(regions.regency,`/api/wilayah/regencies/${regions.province.value}`,'Pilih kabupaten / kota')}catch(e){rateMessage.textContent=e.message}};
regions.regency.onchange=async()=>{chooseRun++;document.getElementById('district_name').value='';document.getElementById('village_name').value='';setRegion(null);resetRates();regions.district.innerHTML='<option value="">Pilih kecamatan</option>';regions.district.disabled=true;regions.village.innerHTML='<option value="">Pilih kelurahan / desa</option>';regions.village.disabled=true;try{if(regions.regency.value)await fillSelect(regions.district,`/api/wilayah/districts/${regions.regency.value}`,'Pilih kecamatan')}catch(e){rateMessage.textContent=e.message}};
regions.district.onchange=async()=>{chooseRun++;document.getElementById('village_name').value='';setRegion(null);resetRates();regions.village.innerHTML='<option value="">Pilih kelurahan / desa</option>';regions.village.disabled=true;try{if(regions.district.value)await fillSelect(regions.village,`/api/wilayah/villages/${regions.district.value}`,'Pilih kelurahan / desa')}catch(e){rateMessage.textContent=e.message}};
regions.village.onchange=()=>{if(!regions.village.value)return;setRegion({province_code:regions.province.value,province_name:selectedName(regions.province),regency_code:regions.regency.value,regency_name:selectedName(regions.regency),district_code:regions.district.value,district_name:selectedName(regions.district),village_code:regions.village.value,village_name:selectedName(regions.village)});persistAddressRegion();loadRates()};
async function loadRates(){if(!currentRegion)return;rates.innerHTML='<option value="">Mengambil ongkir...</option>';rateMessage.textContent='';try{const body={...currentRegion,courier:document.getElementById('courier').value};const r=await fetch('{{ route('shipping.rates') }}',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}','Accept':'application/json'},body:JSON.stringify(body)});const data=await r.json();rates.innerHTML='<option value="">Pilih layanan pengiriman</option>';if(!r.ok)throw new Error(data.message||'Tarif ongkir gagal dimuat');if(!data.length)throw new Error('Tidak ada layanan kurir untuk alamat ini');data.forEach(x=>{const o=document.createElement('option');o.value=x.quote;o.textContent=`${x.courier_name} ${x.service} - Rp${Number(x.cost).toLocaleString('id-ID')} (${x.etd||'-'} hari)`;rates.appendChild(o)});rateMessage.textContent='Tarif otomatis untuk '+currentRegion.village_name+', '+currentRegion.district_name}catch(e){rates.innerHTML='<option value="">Tarif belum tersedia</option>';rateMessage.textContent=e.message}}
document.getElementById('courier').addEventListener('change',loadRates);
rates.onchange=()=>{if(!rates.value)return;const raw=atob(rates.value.split('.')[0]);const q=JSON.parse(new TextDecoder().decode(Uint8Array.from(raw,c=>c.charCodeAt(0))));document.getElementById('shipping_display').textContent='Rp'+Number(q.cost).toLocaleString('id-ID');document.getElementById('grand_total').textContent='Rp'+Number({{$subtotal}}+q.cost).toLocaleString('id-ID')};
const paymentMethodField=document.getElementById('payment_method'), placeOrderButton=document.getElementById('place_order_button');
function syncPaymentMethod(){const choice=document.querySelector('input[name="payment_method_choice"]:checked');if(!choice)return;paymentMethodField.value=choice.value;placeOrderButton.textContent=choice.value==='cod'?'Buat pesanan COD':'Lanjut ke pembayaran'}
document.querySelectorAll('input[name="payment_method_choice"]').forEach(input=>input.addEventListener('change',syncPaymentMethod));
document.getElementById('checkout_form').addEventListener('submit',syncPaymentMethod);
syncPaymentMethod();
</script>
@endsection
