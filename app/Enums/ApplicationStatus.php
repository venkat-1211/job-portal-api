<?php

declare(strict_types=1);

namespace App\Enums;

enum ApplicationStatus: int
{
    case Applied    = 1;
    case Reviewing  = 2;
    case Accepted   = 3;
    case Rejected   = 4;
    case Withdrawn  = 5;

    public function label(): string
    {
        return match($this) {
            self::Applied   => 'Applied',
            self::Reviewing => 'Under Review',
            self::Accepted  => 'Accepted',
            self::Rejected  => 'Rejected',
            self::Withdrawn => 'Withdrawn',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
