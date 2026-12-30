<?php

namespace App\Support;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function ok(mixed $data = null, string $message = 'OK', int $status = 200, array $meta = []): JsonResponse
    {
        return response()->json(['success' => true, 'message' => $message, 'data' => $data, 'meta' => (object) $meta], $status);
    }

    public static function fail(string $message, int $status, array $errors = [], array $headers = []): JsonResponse
    {
        return response()->json([
            'success' => false, 'message' => $message, 'data' => null, 'meta' => (object) [], 'errors' => (object) $errors,
        ], $status, $headers);
    }
}
