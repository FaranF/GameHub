<?php

namespace App;

enum ListType: string
{
    case FAVORITES = 'favorties';
    case CUSTOM = 'custom';
    case WISHLIST = 'wishlist';

    public function label(): string
    {
        return match ($this) {
            self::FAVORITES => 'favorties',
            self::CUSTOM => 'custom',
            self::WISHLIST => 'wishlist',
        };
    }
}
