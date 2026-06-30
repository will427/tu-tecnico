<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Password;
use Override;

class guardarRegistroUsuarioRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|max:255|string',
            'email' => 'required|email|unique:users,email', //SELECT * FROM users WHERE email = ? 
            'password' => ['required', Password::defaults()],
            'password_confirmation' => ['required', 'same:password']
        ];
    }

    #[Override]
    public function messages()
    {
        return [
            'name.required' => 'el campo no puede estar vacio',
            'name.max' => 'no puedes exceder el maximo de caracteres(255)',
            'password.required' => 'formato de la contraseña incorrecto',
            'password_confirmation.confirmed' => 'contraseñas no son iguales'
        ];
    }
}
