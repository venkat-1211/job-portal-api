<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\UserRole;

final class RegisterDTO
{
    public function __construct(
        public readonly string   $name,
        public readonly string   $email,
        public readonly string   $password,
        public readonly UserRole $role,
    ) {}

    public static function fromRequest(array $validated): self
    {
        return new self(
            name:     $validated['name'],
            email:    $validated['email'],
            password: $validated['password'],
            role:     UserRole::from((int) $validated['role']),
        );
    }
}
