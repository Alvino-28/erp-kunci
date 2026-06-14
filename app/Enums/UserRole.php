<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'Admin';
    case Staff = 'Staff';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
