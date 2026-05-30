<?php

namespace App\Models;

use Database\Factories\UserFavoritePublisherFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserFavoritePublisher extends Model
{
    /** @use HasFactory<UserFavoritePublisherFactory> */
    use HasFactory;

    protected $table = 'user_favorite_publishers';

    protected $fillable = [
        'user_id',
        'publisher_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }
}
