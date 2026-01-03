<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller as BaseController;

class ApiController extends BaseController
{
    protected function successResponse(mixed $data = [], string $message = 'Operation successful', array $meta = [])
    {
        return ApiResponse::success($data, $message, $meta);
    }

    protected function errorResponse(string $message = 'Operation failed', int $status = 500, array $meta = [])
    {
        return ApiResponse::error($message, $status, $meta);
    }

    protected function createdResponse(mixed $data = [], string $message = 'Resource created', array $meta = [])
    {
        return ApiResponse::success($data, $message, $meta)->setStatusCode(201);
    }
}
