<?php

namespace App\Models;

use Database\Factories\UserPresenceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPresence extends Model
{
    /** @use HasFactory<UserPresenceFactory> */
    use HasFactory;

    protected $table = 'user_presences';

    protected $fillable = [
        'user_id',
        'status',
        'last_seen_at',
    ];

    protected function casts(): array
    {
        return [
            'last_seen_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
