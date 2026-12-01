<?php

namespace App\Http\Requests\Api\User;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;
use Symfony\Component\Mailer\Exception\HttpTransportException;
use App\Http\Requests\Api\BaseApiRequest;
use Override;
use Illuminate\Validation\Rule;

class UpdateRequest extends BaseApiRequest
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
            'id' => 'required|exists:users',
            'name' => 'string|required',
            'email' => [
                'string',
                'email',
                Rule::unique('users')->ignore($this->route('user')),
            ],
            'phone' => [
                'string',
                'min:10',
                Rule::unique('users')->ignore($this->route('user')),
            ],
            'password' => 'string|min:6'
        ];
    }

    #[Override]
    public function prepareForValidation()
    {
        $this->merge([
            'id' => $this->route('user')
        ]);
    }



}

