<?php

declare(strict_types=1);

namespace App\Enums;

enum JobStatus: int
{
    case Open   = 1;
    case Closed = 2;
    case Draft  = 3;

    public function label(): string
    {
        return match($this) {
            self::Open   => 'Open',
            self::Closed => 'Closed',
            self::Draft  => 'Draft',
        };
    }
}
