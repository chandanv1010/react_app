<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ApiResource extends JsonResource
{

    private const TIMESTAMP = 'Y-m-d\TH:i:s.v\Z';

    /**
     * Trả dữ liệu về cho client khi request được xử lý thành công
    */
    public static function ok($data = null, string $message = '', int $httpStatus = Response::HTTP_OK): JsonResponse{
        return response()->json([
            'status' => true,
            'code' => $httpStatus,
            'data' => $data,
            'message' => $message,
            'timestamp' => now()->format(self::TIMESTAMP)
        ], $httpStatus);
    }

    public static function error($errors = null, string $message = '', int $httpStatus = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse{
        return response()->json([
            'status' => false,
            'code' => $httpStatus,
            'errors' => $errors,
            'message' => $message,
            'timestamp' => now()->format(self::TIMESTAMP)
        ], $httpStatus);
    }

    public static function message(bool $status = true, string $message = '', int $httpStatus = Response::HTTP_OK): JsonResponse{
        return response()->json([
            'status' => $status,
            'code' => $httpStatus,
            'message' => $message,
            'timestamp' => now()->format(self::TIMESTAMP)
        ], $httpStatus);
    }



}
