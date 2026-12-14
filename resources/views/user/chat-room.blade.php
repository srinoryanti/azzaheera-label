@extends('layouts.app')

@section('content')
<style>
.chat-room{background:#fff;border:1px solid #e9ecef;border-top:3px solid #D4AF37;border-radius:12px;box-shadow:0 4px 14px rgba(0,0,0,.06);display:flex;flex-direction:column;height:70vh;min-height:480px;overflow:hidden;}
.chat-room-head{display:flex;align-items:center;gap:14px;padding:14px 18px;border-bottom:1px solid #f1f1f1;background:#fff;}
.chat-room-head img{width:44px;height:44px;border-radius:10px;object-fit:cover;border:1px solid #eee;}
.chat-room-head .chat-head-avatar{width:44px;height:44px;border-radius:50%;background:#141414;color:#D4AF37;display:flex;align-items:center;justify-content:center;font-weight:700;flex-shrink:0;}
.chat-room-head h3{font-size:15px;font-weight:700;margin:0;}
.chat-room-head small{color:#777;font-size:12px;}
.chat-realtime{margin-left:auto;font-size:11px;font-weight:600;color:#146c43;background:#dcf5e3;border-radius:999px;padding:4px 10px;}
.chat-realtime.off{color:#8a6100;background:#fff3d6;}
.chat-messages{flex:1;overflow-y:auto;padding:18px;background:#faf9f6;display:flex;flex-direction:column;gap:10px;}
.chat-msg{max-width:72%;padding:10px 14px;border-radius:14px;font-size:14px;line-height:1.45;word-wrap:break-word;position:relative;}
.chat-msg .msg-time{display:block;font-size:10px;color:#999;margin-top:4px;text-align:right;}
.chat-msg.mine{align-self:flex-end;background:#D4AF37;color:#141414;border-bottom-right-radius:4px;}
.chat-msg.mine .msg-time{color:#5c4c14;}
.chat-msg.theirs{align-self:flex-start;background:#fff;border:1px solid #e9ecef;border-bottom-left-radius:4px;}
.chat-msg.pending{opacity:.6;}
.chat-msg-error{align-self:center;font-size:12px;color:#b02a37;}
.chat-empty-room{margin:auto;text-align:center;color:#888;font-size:14px;}
.chat-empty-room i{display:block;font-size:36px;color:#D4AF37;margin-bottom:8px;}
.chat-form{display:flex;gap:10px;padding:12px 14px;border-top:1px solid #f1f1f1;background:#fff;}
.chat-form textarea{flex:1;resize:none;border:1px solid #ddd;border-radius:10px;padding:10px 12px;font-size:14px;height:46px;max-height:110px;outline:none;transition:border-color .15s;}
.chat-form textarea:focus{border-color:#D4AF37;}
.chat-form button{border:none;background:#141414;color:#D4AF37;border-radius:10px;padding:0 22px;font-weight:700;font-size:14px;transition:background .15s;}
.chat-form button:hover{background:#2a2a2a;}
.chat-form button:disabled{opacity:.5;cursor:not-allowed;}
.chat-product-link{display:inline-flex;align-items:center;gap:6px;font-size:12px;color:#9c7c2a;font-weight:600;text-decoration:none;}
.chat-product-link:hover{text-decoration:underline;}
.page-title{font-weight:800;letter-spacing:.3px;}
@media(max-width:576px){.chat-room{height:65vh;}.chat-msg{max-width:85%;}}
</style>
<main class="pt-90">
  <section class="my-account container py-5">

    @include('partials.flash')
    <div class="d-flex align-items-center justify-content-between mb-4">
      <h2 class="page-title mb-0">Pesan</h2>
      <a href="{{ route('user.chat.index') }}" class="btn btn-outline-dark btn-sm">
        <i class="fa fa-arrow-left me-1"></i> Daftar Percakapan
      </a>
    </div>

    <div class="row">
      <div class="col-lg-3 mb-4">
        @include('user.account-nav')
      </div>

      <div class="col-lg-9">
        <div id="chat-app"
             class="chat-room"
             data-conversation-id="{{ $conversation->id }}"
             data-user-id="{{ Auth::id() }}"
             data-csrf="{{ csrf_token() }}"
             data-store-url="{{ route('user.chat.store', $conversation) }}"
             data-read-url="{{ route('user.chat.read', $conversation) }}"
             data-realtime="{{ config('broadcasting.connections.' . config('broadcasting.default') . '.key') ? '1' : '0' }}"
             data-pusher-key="{{ config('broadcasting.connections.' . config('broadcasting.default') . '.key') }}"
             data-pusher-cluster="{{ config('broadcasting.connections.' . config('broadcasting.default') . '.options.cluster') }}">

          <div class="chat-room-head">
            @if($conversation->product && $conversation->product->image)
              <img src="{{ asset('storage/products/' . $conversation->product->image) }}" alt="{{ $conversation->product->name }}" onerror="this.style.display='none'">
            @else
              <div class="chat-head-avatar"><i class="fa fa-store"></i></div>
            @endif
            <div>
              <h3>Penjual / Toko Azzahera Label</h3>
              @if($conversation->product)
                <a class="chat-product-link" href="{{ route('shop.product.details', $conversation->product->slug) }}">
                  <i class="fa fa-tag"></i> {{ $conversation->product->name }}
                </a>
              @else
                <small>{{ $conversation->subject ?? 'Percakapan' }}</small>
              @endif
            </div>
            <span id="chat-realtime-badge" class="chat-realtime {{ config('broadcasting.connections.' . config('broadcasting.default') . '.key') ? '' : 'off' }}">
              {{ config('broadcasting.connections.' . config('broadcasting.default') . '.key') ? 'Realtime aktif' : 'Muat ulang untuk pesan terbaru' }}
            </span>
          </div>

          <div class="chat-messages" id="chat-messages">
            @forelse($conversation->messages as $message)
              <div class="chat-msg {{ $message->user_id === Auth::id() ? 'mine' : 'theirs' }}" data-message-id="{{ $message->id }}">
                {!! nl2br(e($message->body)) !!}
                <span class="msg-time">{{ $message->created_at->format('d M Y H:i') }}</span>
              </div>
            @empty
              <div class="chat-empty-room" id="chat-empty">
                <i class="fa fa-comments"></i>
                Belum ada pesan. Sapa penjual sekarang!
              </div>
            @endforelse
          </div>

          <form class="chat-form" id="chat-form" autocomplete="off">
            @csrf
            <textarea id="chat-input" name="body" placeholder="Tulis pesan..." rows="1" required maxlength="2000"></textarea>
            <button type="submit" id="chat-send">Kirim</button>
          </form>
        </div>
      </div>
    </div>
  </section>
</main>
@endsection

@push('scripts')
@vite('resources/js/chat.js')
<script>
(function () {
    var app = document.getElementById('chat-app');
    if (!app) return;

    var form = document.getElementById('chat-form');
    var input = document.getElementById('chat-input');
    var box = document.getElementById('chat-messages');
    var sendBtn = document.getElementById('chat-send');
    var empty = document.getElementById('chat-empty');
    var csrf = app.dataset.csrf;

    function scrollBottom() { box.scrollTop = box.scrollHeight; }
    scrollBottom();

    function escapeHtml(str) {
        return str.replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c];
        });
    }

    function appendMessage(msg, mine) {
        if (empty) { empty.remove(); empty = null; }
        var div = document.createElement('div');
        div.className = 'chat-msg ' + (mine ? 'mine' : 'theirs');
        div.dataset.messageId = msg.id || '';
        div.innerHTML = escapeHtml(msg.body).replace(/\n/g, '<br>') +
            '<span class="msg-time">' + (msg.created_at || '') + '</span>';
        box.appendChild(div);
        scrollBottom();
        return div;
    }

    function markRead() {
        fetch(app.dataset.readUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' }
        }).catch(function () {});
    }

    function nowLabel() {
        var d = new Date();
        var months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        function p(n) { return n < 10 ? '0' + n : '' + n; }
        return p(d.getDate()) + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() + ' ' + p(d.getHours()) + ':' + p(d.getMinutes());
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var body = input.value.trim();
        if (!body) return;

        var pending = appendMessage({ body: body, created_at: nowLabel() }, true);
        pending.classList.add('pending');
        input.value = '';
        input.focus();

        fetch(app.dataset.storeUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ body: body })
        })
        .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
        .then(function (r) {
            if (r.ok && r.data.success) {
                var real = document.querySelector('[data-message-id="' + r.data.message.id + '"]');
                if (real && real !== pending) { pending.remove(); return; }
                pending.dataset.messageId = r.data.message.id;
                pending.classList.remove('pending');
                var time = pending.querySelector('.msg-time');
                if (time) time.textContent = r.data.message.created_at;
            } else {
                fail(r.data && r.data.message);
            }
        })
        .catch(function () { fail(null); });

        function fail(msg) {
            pending.remove();
            if (!input.value) input.value = body;
            showError(msg || 'Gagal mengirim pesan. Periksa koneksi Anda.');
        }
    });

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.requestSubmit();
        }
    });

    function showError(text) {
        var div = document.createElement('div');
        div.className = 'chat-msg-error';
        div.textContent = text;
        box.appendChild(div);
        scrollBottom();
        setTimeout(function () { div.remove(); }, 4000);
    }

    window.__chatRoom = {
        app: app,
        onMessage: function (msg) {
            if (msg.user_id !== parseInt(app.dataset.userId, 10)) {
                appendMessage(msg, false);
                markRead();
            }
        },
        setRealtime: function (active) {
            var badge = document.getElementById('chat-realtime-badge');
            if (!badge) return;
            badge.classList.toggle('off', !active);
            badge.textContent = active ? 'Realtime aktif' : 'Muat ulang untuk pesan terbaru';
        }
    };
})();
</script>
@endpush
