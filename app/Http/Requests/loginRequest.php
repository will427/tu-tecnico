<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rules\Password;
use Override;
use Symfony\Component\HttpKernel\Exception\HttpException;

class loginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json(['errors' => $validator->errors()], 422)
        );
    }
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
            'email'=>['required','email'],
            'password' => ['required', Password::defaults()]
        ];
    }

    public function messages()
    {
        return [
            'email.required'=>'el email es un campo requerido',
            'email.email' =>'formato de email es incorrecto',
            'password.required' => 'formato de la contraseña incorrecto',
            'password.min'      => 'La contraseña debe tener al menos 8 caracteres.',
            'password.string'   => 'La contraseña debe ser texto.',
            ];
    }
}
