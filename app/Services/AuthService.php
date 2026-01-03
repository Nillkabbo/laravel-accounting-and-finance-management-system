<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public const DEFAULT_ROLE = 'viewer';

    public function __construct(private UserService $userService)
    {
    }

    public function register(array $attributes): array
    {
        $user = $this->userService->createWithRoles($attributes, self::DEFAULT_ROLE);

        return [
            'user' => $user,
            'token' => $this->createToken($user),
        ];
    }

    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw new AuthenticationException('The provided credentials are incorrect.');
        }

        if (!$user->isActive()) {
            throw new AuthorizationException('Account is inactive.');
        }

        return [
            'user' => $user,
            'token' => $this->createToken($user),
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    private function createToken(User $user): string
    {
        return $user->createToken('api-token')->plainTextToken;
    }
}
