<?php

namespace App\Http\Requests;

use App\Helpers\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;

abstract class ApiRequest extends FormRequest
{
    protected function failedValidation(Validator $validator): void
    {
        $response = ApiResponse::error(
            $validator->errors()->first(),
            JsonResponse::HTTP_UNPROCESSABLE_ENTITY,
            ['errors' => $validator->errors()]
        );

        throw new HttpResponseException($response);
    }
}
