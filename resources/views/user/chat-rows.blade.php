@forelse($conversations as $conversation)
    <a href="{{ route('user.chat.show', $conversation) }}" class="chat-list-item">
        @if($conversation->product && $conversation->product->image)
            <img src="{{ asset('storage/products/' . $conversation->product->image) }}" alt="{{ $conversation->product->name }}" class="chat-list-thumb" onerror="this.style.display='none'">
        @else
            <div class="chat-list-avatar"><i class="fa fa-store"></i></div>
        @endif
        <div class="chat-list-body">
            <div class="chat-list-title">
                {{ $conversation->product->name ?? $conversation->subject ?? 'Percakapan' }}
            </div>
            <div class="chat-list-preview">
                @if($conversation->latestMessage)
                    {{ $conversation->latestMessage->user_id === Auth::id() ? 'Anda: ' : '' }}{{ $conversation->latestMessage->body }}
                @else
                    Belum ada pesan
                @endif
            </div>
        </div>
        <div class="chat-list-meta">
            <span class="chat-list-time">
                {{ $conversation->last_message_at?->diffForHumans() ?? $conversation->created_at->diffForHumans() }}
            </span>
            @if($conversation->unread_count > 0)
                <span class="chat-unread">{{ $conversation->unread_count }}</span>
            @endif
        </div>
    </a>
@empty
    <div class="chat-empty">
        <i class="fa fa-comments"></i>
        <p class="mb-1"><strong>Belum ada percakapan</strong></p>
        <p class="mb-3">Hubungi penjual melalui tombol "Chat dengan Penjual" di halaman produk.</p>
        <a href="{{ route('shop.index') }}" class="btn btn-dark btn-sm px-4">Lihat Produk</a>
    </div>
@endforelse
