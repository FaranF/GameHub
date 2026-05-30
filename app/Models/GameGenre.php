<?php

namespace App\Models;

use Database\Factories\GameGenreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameGenre extends Model
{
    /** @use HasFactory<GameGenreFactory> */
    use HasFactory;

    protected $table = 'game_genres';

    protected $fillable = [
        'game_id',
        'genre_id',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }
}
