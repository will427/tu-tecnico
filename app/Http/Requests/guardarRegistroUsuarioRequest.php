<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class guardarRegistroUsuarioRequest extends FormRequest
{
    protected function failedValidation(Validator $validator): never
    {
        throw new HttpResponseException(
            response()->json(['errors' => $validator->errors()], 422)
        );
    }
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
            'role' => ['required', 'string', Rule::in(['client', 'technician'])],
            'name' => 'required|max:255|string',
            'email' => 'required|email|unique:users,email', // SELECT * FROM users WHERE email = ?
            'password' => ['required','min:8'],
            'password_confirmation' => ['required', 'same:password'],
        ];
    }

    public function messages()
    {
        return [
            'email.required'=>'el email es un campo requerido',
            'email.email' =>'formato de email es incorrecto',
            'email.unique' => 'email ya fue tomado',
            'name.required' => 'el campo no puede estar vacio',
            'name.max' => 'no puedes exceder el maximo de caracteres(255)',
            'password.required' => 'formato de la contraseña incorrecto',
            'password_confirmation.same' => 'contraseñas no son iguales',
            'password_confirmation.required' => 'formato de la contraseña incorrecto'
        ];
    }
    
    
    }
    