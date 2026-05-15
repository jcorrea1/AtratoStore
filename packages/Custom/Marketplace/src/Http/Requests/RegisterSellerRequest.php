<?php

namespace Custom\Marketplace\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterSellerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'       => 'required|string|max:50',
            'last_name'        => 'required|string|max:50',
            'email'            => 'required|email|max:100',
            'password'         => 'required|string|min:8|confirmed',
            'shop_name'        => 'required|string|max:100',
            'shop_description' => 'nullable|string|max:1000',
            'phone'            => 'nullable|string|max:20',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required'  => 'El nombre es obligatorio.',
            'last_name.required'   => 'El apellido es obligatorio.',
            'email.required'       => 'El correo electrónico es obligatorio.',
            'email.email'          => 'Ingresa un correo válido.',
            'password.required'    => 'La contraseña es obligatoria.',
            'password.min'         => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'   => 'Las contraseñas no coinciden.',
            'shop_name.required'   => 'El nombre de la tienda es obligatorio.',
        ];
    }
}
