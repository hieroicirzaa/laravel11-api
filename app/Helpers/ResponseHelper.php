<?php

namespace App\Helpers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

class ResponseHelper
{
    public static function success(mixed $data = null, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'meta' => [
                'status_code' => (string)$status,
                'status_desc' => $message,
            ],
            'data' => $data,
        ], $status);
    }

    public static function error(string $message = 'Error', int $status = 400, array $errors = []): JsonResponse
    {
        return response()->json([
            'meta' => [
                'status_code' => (string)$status,
                'status_desc' => $message,
            ],
            'errors' => $errors ?: null,
        ], $status);
    }

    public static function paginated(LengthAwarePaginator $paginator, $items, string $message = 'Success', int $status = 200): JsonResponse
    {
        return response()->json([
            'meta' => [
                'status_code' => (string)$status,
                'status_desc' => $message,
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'from'         => $paginator->firstItem(),
                    'to'           => $paginator->lastItem(),
                    'per_page'     => $paginator->perPage(),
                    'total'        => $paginator->total(),
                    'last_page'    => $paginator->lastPage(),
                ],
            ],
            'data' => $items,
        ], $status);
    }
}
