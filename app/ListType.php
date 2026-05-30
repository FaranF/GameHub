<?php

namespace App;

enum ListType: string
{
    case Favorites = 'favorites';
    case Custom = 'custom';
    case Wishlist = 'wishlist';

    public function label(): string
    {
        return match ($this) {
            self::Favorites => 'favorites',
            self::Custom => 'custom',
            self::Wishlist => 'wishlist',
        };
    }
}
