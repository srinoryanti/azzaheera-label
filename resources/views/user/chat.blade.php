@extends('layouts.app')

@section('content')
<style>
.chat-list-card{background:#fff;border:1px solid #e9ecef;border-top:3px solid #D4AF37;border-radius:12px;box-shadow:0 4px 14px rgba(0,0,0,.06);overflow:hidden;}
.chat-list-item{display:flex;gap:14px;align-items:center;padding:16px 18px;border-bottom:1px solid #f1f1f1;text-decoration:none;color:inherit;transition:background .15s;}
.chat-list-item:last-child{border-bottom:none;}
.chat-list-item:hover{background:#fffbf0;}
.chat-list-avatar{width:46px;height:46px;border-radius:50%;background:#141414;color:#D4AF37;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0;}
.chat-list-thumb{width:46px;height:46px;border-radius:10px;object-fit:cover;border:1px solid #eee;flex-shrink:0;}
.chat-list-body{flex:1;min-width:0;}
.chat-list-title{font-weight:700;font-size:14px;margin-bottom:2px;}
.chat-list-preview{font-size:13px;color:#777;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.chat-list-meta{display:flex;flex-direction:column;align-items:flex-end;gap:6px;flex-shrink:0;}
.chat-list-time{font-size:11px;color:#999;}
.chat-unread{background:#D4AF37;color:#141414;font-size:11px;font-weight:700;border-radius:999px;padding:2px 8px;min-width:22px;text-align:center;}
.chat-empty{padding:45px 20px;text-align:center;color:#777;}
.chat-empty i{font-size:40px;color:#D4AF37;margin-bottom:12px;display:block;}
.page-title{font-weight:800;letter-spacing:.3px;}
</style>
<main class="pt-90">
  <section class="my-account container py-5">

    @include('partials.flash')
    <h2 class="page-title mb-4">Pesan</h2>

    <div class="row">
      <div class="col-lg-3 mb-4">
        @include('user.account-nav')
      </div>

      <div class="col-lg-9">
        <div class="chat-list-card" id="chat-list" data-channel="user-chats.{{ Auth::id() }}" data-refresh-url="{{ route('user.chat.refresh') }}" data-realtime="{{ config('broadcasting.default') === 'pusher' && config('broadcasting.connections.pusher.key') ? '1' : '0' }}" data-pusher-key="{{ config('broadcasting.connections.pusher.key') }}" data-pusher-cluster="{{ config('broadcasting.connections.pusher.options.cluster') ?? 'mt1' }}">
          <div id="chat-list-items">
            @include('user.chat-rows')
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
@vite('resources/js/chat.js')
@endpush
