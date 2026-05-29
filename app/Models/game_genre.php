<?php

namespace App\Models;

use Database\Factories\GameGenreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class game_genre extends Model
{
    /** @use HasFactory<GameGenreFactory> */
    use HasFactory;
}
