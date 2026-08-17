<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Helpers\ApiResponse;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    private AuthService $authService;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(RegisterRequest $request): JsonResponse {
        
        $user = $this->authService->register($request->validated());

        return ApiResponse::success([
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }
}
