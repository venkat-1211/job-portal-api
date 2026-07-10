<?php

declare(strict_types=1);

namespace App\Enums;

enum UserRole: int
{
    case Candidate = 1;
    case Employer  = 2;
    case Admin     = 3;

    public function label(): string
    {
        return match($this) {
            self::Candidate => 'Candidate',
            self::Employer  => 'Employer',
            self::Admin     => 'Admin',
        };
    }
}
