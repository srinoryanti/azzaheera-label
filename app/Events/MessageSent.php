<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message) {}

    public static function dispatchMessage(Message $message): void
    {
        $connection = config('broadcasting.default');
        $key = config("broadcasting.connections.{$connection}.key");

        if ($key) {
            try {
                static::dispatch($message);
            } catch (\Throwable $e) {
                // Broadcast gagal (Pusher down/lambat) tidak boleh menggagalkan
                // pengiriman pesan yang sudah tersimpan — UI punya fallback polling.
                \Illuminate\Support\Facades\Log::warning('Broadcast chat gagal.', ['message_id' => $message->id, 'error' => $e->getMessage()]);
            }
        }
    }

    public function broadcastOn(): array
    {
        $channels = [
            new PrivateChannel('conversation.'.$this->message->conversation_id),
            new PrivateChannel('admin-chats'),
        ];

        $buyerId = $this->message->conversation?->user_id;
        if ($buyerId) {
            $channels[] = new PrivateChannel('user-chats.'.$buyerId);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'user_id' => $this->message->user_id,
            'sender_name' => $this->message->sender?->name ?? 'Pengguna',
            'body' => $this->message->body,
            'created_at' => $this->message->created_at?->toIso8601String(),
        ];
    }
}
