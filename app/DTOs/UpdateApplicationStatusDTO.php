<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\ApplicationStatus;

final class UpdateApplicationStatusDTO
{
    public function __construct(
        public readonly ApplicationStatus $status,
    ) {}

    public static function fromRequest(array $validated): self
    {
        return new self(
            status: ApplicationStatus::from((int) $validated['status']),
        );
    }
}
