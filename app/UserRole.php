<?php

namespace App;

enum UserRole: string
{
    case USER = 'user';
    case MODERATOR = 'moderator';
    case ADMIN = 'admin';

    public function label(): string
    {
        return match ($this) {
            self::USER => 'user',
            self::MODERATOR => 'moderator',
            self::ADMIN => 'admin',
        };
    }
}
