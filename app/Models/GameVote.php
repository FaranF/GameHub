<?php

namespace App\Models;

use Database\Factories\GameVoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameVote extends Model
{
    /** @use HasFactory<GameVoteFactory> */
    use HasFactory;

    protected $table = 'game_votes';

    protected $fillable = [
        'user_id',
        'game_id',
        'vote',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
