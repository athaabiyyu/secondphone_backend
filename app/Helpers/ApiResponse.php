<?php
namespace App\Helpers;
use Illuminate\Http\JsonResponse;

class ApiResponse {
     public static function success(mixed $data = null, string $message = 'Success', int $status = 200
     ): JsonResponse{
          return response()->json([
               'success' => true,
               'message' => $message,
               'data' => $data
          ], $status);
     }

     public static function badRequest(mixed $data=null, string $message='Bad Request', int $status=400
     ): JsonResponse{
          return response()->json([
               'success' => false,
               'message' => $message,
               'data' => $data
          ], $status);
     }
}