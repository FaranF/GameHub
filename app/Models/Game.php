<?php

namespace App\Models;

use Database\Factories\GameFactory;
use Illuminate\Database\Eloquent\Casts\AsArrayObject;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory;

    protected $fillable = [
        'publisher_id',
        'title',
        'slug',
        'release_date',
        'description',
        'cover_image_url',
        'steam_page_url',
        'images',
        'trailer_urls',
        'upvotes_count',
        'downvotes_count',
        'score',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'images' => AsArrayObject::class,
            'trailer_urls' => AsArrayObject::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(GameVote::class);
    }
}
