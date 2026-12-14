@forelse($conversations as $conversation)
    <tr>
        <td>
            <div class="fw-semibold">{{ $conversation->user->name ?? '-' }}</div>
            <small class="text-muted">{{ $conversation->user->email ?? '' }}</small>
        </td>
        <td>
            @if($conversation->product)
                <a href="{{ route('shop.product.details', $conversation->product->slug) }}" target="_blank" class="text-decoration-none">
                    {{ $conversation->product->name }}
                </a>
            @else
                {{ $conversation->subject ?? 'Percakapan umum' }}
            @endif
        </td>
        <td>
            @if($conversation->latestMessage)
                {{ \Illuminate\Support\Str::limit($conversation->latestMessage->body, 60) }}
            @else
                <span class="text-muted">Belum ada pesan</span>
            @endif
        </td>
        <td>{{ $conversation->last_message_at?->format('d M Y H:i') ?? $conversation->created_at->format('d M Y H:i') }}</td>
        <td>
            @if($conversation->unread_count > 0)
                <span class="badge text-bg-warning">{{ $conversation->unread_count }} baru</span>
            @else
                <span class="badge text-bg-success">Dibaca</span>
            @endif
        </td>
        <td>
            <a href="{{ route('admin.chats.show', $conversation) }}" class="btn-delete" title="Buka chat" style="background:#141414;color:#D4AF37;">
                <i class="bi bi-chat-dots"></i>
            </a>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center text-muted py-4">Belum ada percakapan dari pembeli.</td>
    </tr>
@endforelse
