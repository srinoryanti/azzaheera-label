@extends('layouts.app')

@section('content')
<style>
.page-title{font-weight:800;letter-spacing:.3px;}
.dash-card{background:#fff;border:1px solid #e9ecef;border-top:3px solid #D4AF37;border-radius:12px;box-shadow:0 4px 14px rgba(0,0,0,.06);padding:20px;height:100%;}
.dash-stat-label{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.6px;color:#8a8378;}
.dash-stat-value{font-size:28px;font-weight:800;color:#141414;margin:8px 0 6px;line-height:1;}
.dash-stat-link{font-size:13px;font-weight:600;color:#9c7c2a;text-decoration:none;}
.dash-stat-link:hover{color:#141414;text-decoration:underline;}
.dash-card-table{padding:0;overflow:hidden;}
.dash-card-head{display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #f1f1f1;}
.dash-card-head h3{margin:0;font-size:15px;font-weight:700;color:#141414;}
.dash-card-table .table>:not(caption)>tr>th{background:#141414 !important;color:#fff !important;border-color:#141414 !important;padding:.625rem 1rem !important;font-size:12px !important;text-transform:uppercase !important;}
.dash-card-table .table-bordered>:not(caption)>tr>th,
.dash-card-table .table-bordered>:not(caption)>tr>td{border-color:#6a6e51 !important;}
.dash-card-table .table>tr>td{padding:.75rem 1rem !important;font-size:13px !important;vertical-align:middle;}
.badge{text-transform:lowercase;border-radius:999px !important;padding:6px 12px !important;font-size:11px !important;}
.status-waiting{background:#e8efea !important;color:#33544a !important;}
.status-payment{background:#fff3d6 !important;color:#8a6100 !important;}
.status-processing{background:#e0efff !important;color:#0b5ed7 !important;}
.status-shipped{background:#d9f3fb !important;color:#087990 !important;}
.status-delivered{background:#dcf5e3 !important;color:#146c43 !important;}
.status-canceled{background:#fde2e4 !important;color:#b02a37 !important;}
.status-ordered{background:#e9ecef !important;color:#495057 !important;}
.dash-empty{padding:36px 20px;text-align:center;color:#777;font-size:14px;}
</style>
<main class="pt-90">
  <section class="my-account container py-5">

    @include('partials.flash')
    <h2 class="page-title mb-1">Dasbor</h2>
    <p class="text-muted mb-4">Halo, <strong>{{ Auth::user()->name }}</strong> 👋 Senang bertemu kembali!</p>

    <div class="row">
      <div class="col-lg-3 mb-4">
        @include('user.account-nav')
      </div>

      <div class="col-lg-9">

        <div class="row g-3 mb-4">
          <div class="col-md-4">
            <div class="dash-card">
              <div class="dash-stat-label">Total Pesanan</div>
              <div class="dash-stat-value">{{ $totalPesanan }}</div>
              <a href="{{ route('user.orders') }}" class="dash-stat-link">Lihat Pesanan <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dash-card">
              <div class="dash-stat-label">Sedang Berjalan</div>
              <div class="dash-stat-value">{{ $aktif }}</div>
              <a href="{{ route('user.orders') }}" class="dash-stat-link">Lihat Pesanan <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
          <div class="col-md-4">
            <div class="dash-card">
              <div class="dash-stat-label">Selesai</div>
              <div class="dash-stat-value">{{ $selesai }}</div>
              <a href="{{ route('user.orders') }}" class="dash-stat-link">Lihat Pesanan <i class="fa fa-arrow-right"></i></a>
            </div>
          </div>
        </div>

        <div class="dash-card dash-card-table mb-4">
          <div class="dash-card-head">
            <h3>Pesanan Terbaru</h3>
            <a href="{{ route('user.orders') }}" class="btn btn-sm btn-dark rounded-pill px-3">Lihat Semua</a>
          </div>

          @if($recentOrders->isEmpty())
            <div class="dash-empty">
              Belum ada pesanan. <a href="{{ route('shop.index') }}" class="dash-stat-link">Mulai belanja</a>
            </div>
          @else
            <div class="table-responsive">
              <table class="table table-bordered mb-0">
                <thead>
                  <tr>
                    <th width="50">No</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th width="90">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($recentOrders as $order)
                    <tr>
                      <td class="fw-bold">{{ $loop->iteration }}</td>
                      <td>{{ $order->created_at->format('d M Y H:i') }}</td>
                      <td><strong>Rp{{ number_format($order->total, 0, ',', '.') }}</strong></td>
                      <td>
                        @switch($order->status)
                          @case('waiting_verification')<span class="badge status-waiting">menunggu verifikasi</span>@break
                          @case('pending_payment')<span class="badge status-payment">menunggu pembayaran</span>@break
                          @case('processing')<span class="badge status-processing">diproses</span>@break
                          @case('shipped')<span class="badge status-shipped">dikirim</span>@break
                          @case('delivered')<span class="badge status-delivered">selesai</span>@break
                          @case('canceled')<span class="badge status-canceled">dibatalkan</span>@break
                          @case('ordered')<span class="badge status-ordered">diproses</span>@break
                          @default<span class="badge status-ordered">{{ strtolower(str_replace('_',' ',$order->status)) }}</span>
                        @endswitch
                      </td>
                      <td class="text-center">
                        <a href="{{ route('user.order.details', ['order_id' => $order->id]) }}" class="btn btn-sm btn-dark">Detail</a>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>

      </div>
    </div>
  </section>
</main>
@endsection
