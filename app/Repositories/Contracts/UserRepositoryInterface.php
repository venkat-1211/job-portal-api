<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\DTOs\RegisterDTO;
use App\Models\User;

interface UserRepositoryInterface
{
    public function create(RegisterDTO $dto): User;
    public function findByEmail(string $email): ?User;
    public function findById(int $id): ?User;
}
