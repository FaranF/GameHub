<?php

namespace App\Models;

use Database\Factories\UserFavoriteGenreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserFavoriteGenre extends Model
{
    /** @use HasFactory<UserFavoriteGenreFactory> */
    use HasFactory;

    protected $table = 'user_favorite_genres';

    protected $fillable = [
        'user_id',
        'genre_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function genre(): BelongsTo
    {
        return $this->belongsTo(Genre::class);
    }
}
