<?php

declare(strict_types=1);

namespace App\DTOs;

final class LoginDTO
{
    public function __construct(
        public readonly string $email,
        public readonly string $password,
        public readonly bool   $rememberMe,
    ) {}

    public static function fromRequest(array $validated): self
    {
        return new self(
            email:      $validated['email'],
            password:   $validated['password'],
            rememberMe: (bool) ($validated['remember_me'] ?? false),
        );
    }
}
