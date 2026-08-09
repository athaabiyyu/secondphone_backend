<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use Illuminate\Http\JsonResponse;   

class HealthController extends Controller
{
    public function check(): JsonResponse {
        return ApiResponse::success(
            [
                'app' => 'SecondPhone API',
                'version' => 'v1',
            ],
            'Backend is running',
        );
    }
}
