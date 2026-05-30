<?php

namespace App\Models;

use App\ListType;
use Database\Factories\GameListFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GameList extends Model
{
    /** @use HasFactory<GameListFactory> */
    use HasFactory;

    protected $table = 'game_lists';

    protected $fillable = [
        'user_id',
        'title',
        'type',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'type' => ListType::class,
            'is_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(GameListItem::class, 'list_id');
    }
}
