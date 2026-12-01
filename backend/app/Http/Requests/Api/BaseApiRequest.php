<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Symfony\Component\Mailer\Exception\HttpTransportException;

class BaseApiRequest extends FormRequest
{

    public function failedValidation(Validator $validator){
        $resource = ApiResource::error($validator->errors(), "Kiểm tra dữ liệu không thành công", Response::HTTP_UNPROCESSABLE_ENTITY);
        throw new HttpResponseException($resource);
    }
}

