<?php

namespace App\Http\Requests\Api\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Symfony\Component\Mailer\Exception\HttpTransportException;
use App\Http\Requests\Api\BaseApiRequest;

class LoginRequest extends BaseApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => 'string|email|required',
            'password' => 'string|required|min:6'
        ];
    }

    public function messages(): array {
        return [
            'email.string' => ':attribute không đúng định dạng chuỗi',
            'email.email' => ':attribute không đúng định dạng Email',
            'email.required' => ':attribute không được để trống',
            'password.string' => ':attribute không đúng định dạng chuỗi',
            'password.min' => ':attribute phải tối thiểu có :min kí tự',
            'password.required' => ':attribute không được để trống'
        ];
    }

    public function attributes(): array {
        return [
            'password' => "Mật khẩu"
        ];
    }

}

