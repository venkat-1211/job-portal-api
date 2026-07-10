<?php

declare(strict_types=1);

namespace App\Services;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
    ) {}

    /**
     * Register a new user and return access token.
     */
    public function register(RegisterDTO $dto): array
    {
        return DB::transaction(function () use ($dto) {
            $user  = $this->userRepository->create($dto);
            $token = $user->createToken('api-token')->plainTextToken;

            return ['user' => $user, 'token' => $token];
        });
    }

    /**
     * Authenticate and return token.
     *
     * @throws AuthenticationException
     */
    public function login(LoginDTO $dto): array
    {
        $user = $this->userRepository->findByEmail($dto->email);

        if (!$user || !Hash::check($dto->password, $user->password)) {
            throw new AuthenticationException('Invalid credentials provided.');
        }

        if (!$user->isActive()) {
            throw new AuthenticationException('Your account has been deactivated.');
        }

        // Revoke old tokens to prevent token accumulation
        $user->tokens()->delete();

        $tokenName = $dto->rememberMe ? 'remember-me-token' : 'api-token';
        $expiry    = $dto->rememberMe ? now()->addDays(30) : now()->addDay();

        $token = $user->createToken($tokenName, ['*'], $expiry)->plainTextToken;

        return ['user' => $user, 'token' => $token];
    }

    /**
     * Revoke the current user's token.
     */
    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    /**
     * Revoke ALL tokens for the user.
     */
    public function logoutAll(User $user): void
    {
        $user->tokens()->delete();
    }
}
