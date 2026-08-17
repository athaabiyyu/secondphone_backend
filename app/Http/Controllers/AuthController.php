<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Helpers\ApiResponse;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse {
        return ApiResponse::success([
            'name' => $request->name,
            'email' => $request->email,
        ]);
    }
}
