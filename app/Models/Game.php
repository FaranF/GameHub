<?php

namespace App\Models;

use Database\Factories\GameFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    /** @use HasFactory<GameFactory> */
    use HasFactory;

    protected $casts = [
        'images' => AsArrayObject::class,
        'trailer_urls' => AsArrayObject::class,
    ];
}
