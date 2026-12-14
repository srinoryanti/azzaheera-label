<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminChatController extends Controller
{
    public function index()
    {
        $conversations = $this->conversationQuery()->get();

        return view('admin.chats', compact('conversations'));
    }

    public function refresh()
    {
        $conversations = $this->conversationQuery()->get();

        return response()->json([
            'rows' => view('admin.chats-rows', compact('conversations'))->render(),
            'unread' => \App\Models\Message::unreadCountFor(Auth::user()),
        ]);
    }

    protected function conversationQuery()
    {
        $admin = Auth::user();

        return Conversation::query()
            ->with(['user:id,name,email', 'latestMessage.sender', 'product:id,name,slug,image'])
            ->withCount(['messages as unread_count' => function ($query) use ($admin) {
                $query->whereNull('read_at')->where('user_id', '!=', $admin->id);
            }])
            ->orderByDesc('last_message_at');
    }

    public function show(Conversation $conversation)
    {
        $conversation->load(['user:id,name,email,mobile', 'product:id,name,slug,image', 'messages.sender']);
        $conversation->messages()
            ->whereNull('read_at')
            ->where('user_id', '!=', Auth::id())
            ->update(['read_at' => now()]);

        return view('admin.chat-room', compact('conversation'));
    }

    public function store(Request $request, Conversation $conversation)
    {
        $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $message = $conversation->messages()->create([
            'user_id' => Auth::id(),
            'body' => $request->body,
        ]);

        $conversation->update(['last_message_at' => $message->created_at]);

        MessageSent::dispatchMessage($message->fresh('sender'));

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'conversation_id' => $message->conversation_id,
                'user_id' => $message->user_id,
                'sender_name' => $message->sender?->name ?? 'Admin',
                'body' => $message->body,
                'created_at' => $message->created_at->format('d M Y H:i'),
                'is_mine' => true,
            ],
        ]);
    }

    public function read(Conversation $conversation)
    {
        $conversation->messages()
            ->whereNull('read_at')
            ->where('user_id', '!=', Auth::id())
            ->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }
}
