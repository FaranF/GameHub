<?php

namespace App;

enum UserStatus: string
{
    case ONLINE = 'online';
    case OFFLINE = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::ONLINE => 'online',
            self::OFFLINE => 'offline',
        };
    }
}
