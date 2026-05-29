<?php

namespace App\Models;

use Database\Factories\GameListItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class game_list_item extends Model
{
    /** @use HasFactory<GameListItemFactory> */
    use HasFactory;
}
