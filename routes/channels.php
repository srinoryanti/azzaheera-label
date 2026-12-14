<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('conversation.{id}', function ($user, $id) {
    $conversation = Conversation::find($id);

    if (! $conversation) {
        return false;
    }

    return $conversation->user_id === $user->id || $user->utype === 'ADMIN';
});

Broadcast::channel('admin-chats', function ($user) {
    return $user->utype === 'ADMIN';
});

Broadcast::channel('user-chats.{userId}', function ($user, $userId) {
    return (int) $user->id === (int) $userId;
});
