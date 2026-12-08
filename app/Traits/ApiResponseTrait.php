<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait ApiResponseTrait
{

    protected function successResponse(
        string $message = 'Success',
        $data = null,
        int $status = 200
    )
    {
        return response()->json([
            'message' => $message,
            'data' => $data,
        ], $status);
    }
    protected function errorResponse(
        string $message ='Something went wrong',
        $error = null ,
        int $status = 500 
        )
    {
        return response()->json([
            'error' => $message,
            'data' => $error,
        ], $status);
    }
    protected function paginatedResponse(
        string $message = 'Data Retrieved Successfully', 
        $data = null,
        $paginator,
        int $status = 200,
        array $stats = [],
    )
    {
        return response()->json([
        'message' => $message,
        'data'=> $data,
        'pagination' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'next_page_url' => $paginator->nextPageUrl(),
                'prev_page_url' => $paginator->previousPageUrl(),
        ],
        'stats' => $stats,
        ], $status);
    }
    protected function getLimit(Request $request, int $default = 10):int
    {
        return $request->input('limit', $default);
    }
}
