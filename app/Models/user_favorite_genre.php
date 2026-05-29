<?php

namespace App\Models;

use Database\Factories\UserFavoriteGenreFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class user_favorite_genre extends Model
{
    /** @use HasFactory<UserFavoriteGenreFactory> */
    use HasFactory;
}
