<?php

namespace App\Helpers;

class ApiResponse
{
    static public function sendResponse($data, $status = 200, $message = null)
    {
        $response = [
            'data' => $data,
            'status' => $status,
            'message' => $message,
        ];
        return response()->json($response, $status);
    }
}
