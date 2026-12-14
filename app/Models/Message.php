<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'user_id',
        'body',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function unreadCountFor(User $user): int
    {
        return self::whereNull('read_at')
            ->where('user_id', '!=', $user->id)
            ->whereHas('conversation', function ($query) use ($user) {
                if ($user->utype !== 'ADMIN') {
                    $query->where('user_id', $user->id);
                }
            })
            ->count();
    }
}
