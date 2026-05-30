<?php

namespace App\Models;

use Database\Factories\GameListItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GameListItem extends Model
{
    /** @use HasFactory<GameListItemFactory> */
    use HasFactory;

    protected $table = 'game_list_items';

    protected $fillable = [
        'list_id',
        'game_id',
    ];

    public function list(): BelongsTo
    {
        return $this->belongsTo(GameList::class, 'list_id');
    }

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }
}
