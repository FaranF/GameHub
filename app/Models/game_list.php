<?php

namespace App\Models;

use Database\Factories\GameListFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class game_list extends Model
{
    /** @use HasFactory<GameListFactory> */
    use HasFactory;

    protected $casts = [
        'type' => ListType::class,
    ];
}
