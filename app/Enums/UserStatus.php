<?php

declare(strict_types=1);

namespace App\Enums;

enum UserStatus: int
{
    case Active   = 1;
    case Inactive = 0;

    public function label(): string
    {
        return match($this) {
            self::Active   => 'Active',
            self::Inactive => 'Inactive',
        };
    }
}
