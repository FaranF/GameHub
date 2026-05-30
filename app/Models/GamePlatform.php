<?php

namespace App\Models;

use Database\Factories\GamePlatformFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GamePlatform extends Model
{
    /** @use HasFactory<GamePlatformFactory> */
    use HasFactory;

    protected $table = 'game_platforms';

    protected $fillable = [
        'game_id',
        'platform_id',
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
