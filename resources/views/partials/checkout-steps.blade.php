{{-- Indikator proses checkout — pakai: @include('partials.checkout-steps', ['step' => 1|2|3, 'sub2' => '...', 'sub3' => '...']) --}}
@php
  $step = $step ?? 1;
  $sub1 = $sub1 ?? 'Akun terverifikasi';
  $sub2 = $sub2 ?? 'Pilih alamat pengiriman';
  $sub3 = $sub3 ?? 'Pilih metode pembayaran';
@endphp
<style>
  .co-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin: 2px 0 26px; }
  .co-steps .cs-head { display: flex; align-items: baseline; gap: 10px; }
  .co-steps .cs-num, .co-steps .cs-title { font-size: 15px; font-weight: 800; color: #141414; text-transform: uppercase; letter-spacing: .4px; }
  .co-steps .cs-sub { font-size: 12.5px; color: #8a8378; margin-top: 7px; }
  .co-steps .cs-line { height: 2px; background: #e6e6e6; margin-top: 16px; }
  .co-steps .cs-item.done .cs-line, .co-steps .cs-item.active .cs-line { background: #141414; }
  .co-steps .cs-item:not(.done):not(.active) .cs-num,
  .co-steps .cs-item:not(.done):not(.active) .cs-title { color: #8a8378; }
  @media (max-width: 640px) {
    .co-steps { grid-template-columns: 1fr; gap: 14px; }
    .co-steps .cs-num, .co-steps .cs-title { font-size: 13.5px; }
    .co-steps .cs-line { margin-top: 10px; }
  }
</style>
<div class="co-steps" role="list" aria-label="Proses checkout">
  <div class="cs-item {{ $step > 1 ? 'done' : 'active' }}" role="listitem">
    <div class="cs-head"><span class="cs-num">01</span><span class="cs-title">Akun</span></div>
    <div class="cs-sub">{{ $sub1 }}</div>
    <div class="cs-line"></div>
  </div>
  <div class="cs-item {{ $step > 2 ? 'done' : ($step === 2 ? 'active' : '') }}" role="listitem">
    <div class="cs-head"><span class="cs-num">02</span><span class="cs-title">Pengiriman</span></div>
    <div class="cs-sub">{{ $sub2 }}</div>
    <div class="cs-line"></div>
  </div>
  <div class="cs-item {{ $step === 3 ? 'active' : '' }}" role="listitem">
    <div class="cs-head"><span class="cs-num">03</span><span class="cs-title">Pembayaran</span></div>
    <div class="cs-sub">{{ $sub3 }}</div>
    <div class="cs-line"></div>
  </div>
</div>
