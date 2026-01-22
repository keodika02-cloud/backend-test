<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Return a success response.
     *
     * @param mixed $data
     * @param string $message
     * @param int $code
     * @param array $meta
     * @return JsonResponse
     */
    protected function success($data = [], $message = 'Thành công', $code = 200, $meta = []): JsonResponse
    {
        $response = [
            'code' => $code,
            'status' => 'success',
            'message' => $message,
            'data' => $data,
            'error' => null,
            'trace_id' => request()->header('X-Trace-ID'),
        ];

        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        return response()->json($response, $code);
    }

    /**
     * Return a failure response.
     *
     * @param string $message
     * @param int $code
     * @param mixed $error
     * @return JsonResponse
     */
    protected function fail($message = 'Thất bại', $code = 400, $error = null): JsonResponse
    {
         $response = [
            'code' => $code,
            'status' => 'fail',
            'message' => $message,
            'data' => null,
            'error' => $error,
            'trace_id' => request()->header('X-Trace-ID'),
        ];
        return response()->json($response, $code);
    }
}
