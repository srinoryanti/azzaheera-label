<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        $conversations = $this->conversationQuery()->get();

        return view('user.chat', compact('conversations'));
    }

    public function refresh()
    {
        $conversations = $this->conversationQuery()->get();

        return response()->json([
            'rows' => view('user.chat-rows', compact('conversations'))->render(),
            'unread' => Message::unreadCountFor(Auth::user()),
        ]);
    }

    protected function conversationQuery()
    {
        $user = Auth::user();

        return Conversation::where('user_id', $user->id)
            ->with(['latestMessage.sender', 'product:id,name,slug,image'])
            ->withCount(['messages as unread_count' => function ($query) use ($user) {
                $query->whereNull('read_at')->where('user_id', '!=', $user->id);
            }])
            ->orderByDesc('last_message_at');
    }

    public function start(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|integer|exists:products,id',
            'body' => 'nullable|string|max:2000',
        ]);

        $user = Auth::user();
        $body = trim((string) $request->body);

        $query = Conversation::where('user_id', $user->id);
        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        } else {
            $query->whereNull('product_id');
        }

        $conversation = $query->first();

        if (! $conversation) {
            $conversation = Conversation::create([
                'user_id' => $user->id,
                'product_id' => $request->product_id,
                'subject' => $request->product_id ? 'Pertanyaan produk' : 'Percakapan umum',
            ]);
        }

        if ($body !== '') {
            $this->pushMessage($conversation, $user, $body);
        }

        return redirect()->route('user.chat.show', $conversation)
            ->with('success', 'Percakapan dimulai.');
    }

    public function show(Conversation $conversation)
    {
        abort_unless($conversation->user_id === Auth::id(), 403);

        $conversation->load(['product:id,name,slug,image', 'messages.sender']);
        $conversation->messages()
            ->whereNull('read_at')
            ->where('user_id', '!=', Auth::id())
            ->update(['read_at' => now()]);

        return view('user.chat-room', compact('conversation'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->user_id === Auth::id(), 403);

        $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $message = $this->pushMessage($conversation, Auth::user(), $request->body);

        return response()->json([
            'success' => true,
            'message' => $this->payload($message, Auth::id()),
        ]);
    }

    public function read(Conversation $conversation)
    {
        abort_unless($conversation->user_id === Auth::id(), 403);

        $conversation->messages()
            ->whereNull('read_at')
            ->where('user_id', '!=', Auth::id())
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    protected function pushMessage(Conversation $conversation, $sender, string $body): Message
    {
        $message = $conversation->messages()->create([
            'user_id' => $sender->id,
            'body' => $body,
        ]);

        $conversation->update(['last_message_at' => $message->created_at]);

        MessageSent::dispatchMessage($message->fresh('sender'));

        return $message;
    }

    protected function payload(Message $message, int $viewerId): array
    {
        return [
            'id' => $message->id,
            'conversation_id' => $message->conversation_id,
            'user_id' => $message->user_id,
            'sender_name' => $message->sender?->name ?? 'Pengguna',
            'body' => $message->body,
            'created_at' => $message->created_at->format('d M Y H:i'),
            'is_mine' => $message->user_id === $viewerId,
        ];
    }
}
