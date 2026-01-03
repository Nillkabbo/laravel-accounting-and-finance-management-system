<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use function App\Helpers\logActivity;

class AuthController extends ApiController
{
    public function __construct(private AuthService $service)
    {
    }

    public function register(RegisterRequest $request)
    {
        $payload = $this->service->register(
            Arr::except($request->validated(), ['password_confirmation', 'terms'])
        );

        logActivity('auth.register', User::class, $payload['user']->id);

        return $this->createdResponse($payload);
    }

    public function login(LoginRequest $request)
    {
        $payload = $this->service->login($request->email, $request->password);

        logActivity('auth.login', User::class, $payload['user']->id);

        return $this->successResponse($payload);
    }

    public function logout(Request $request)
    {
        $user = $request->user();

        if ($user) {
            logActivity('auth.logout', User::class, $user->id);
            $this->service->logout($user);
        }

        return $this->successResponse([], 'Logged out.');
    }
}
