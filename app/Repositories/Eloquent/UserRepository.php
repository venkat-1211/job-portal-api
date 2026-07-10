<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\DTOs\RegisterDTO;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;

class UserRepository implements UserRepositoryInterface
{
    public function create(RegisterDTO $dto): User
    {
        return User::create([
            'name'     => $dto->name,
            'email'    => $dto->email,
            'password' => $dto->password,
            'role'     => $dto->role->value,
            'status'   => 1,
        ]);
    }

    public function findByEmail(string $email): ?User
    {
        return once(fn () => User::where('email', $email)->first());
    }

    public function findById(int $id): ?User
    {
        return User::find($id);
    }
}
