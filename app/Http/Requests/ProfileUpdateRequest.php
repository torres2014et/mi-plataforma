<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    /**
     * El teléfono se acepta con espacios o guiones ("310 123 4567") y se
     * guarda solo con dígitos.
     */
    protected function prepareForValidation(): void
    {
        if ($this->filled('telefono')) {
            $this->merge(['telefono' => preg_replace('/\D+/', '', (string) $this->telefono)]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // Mismas reglas que el registro; la dirección se usa como predeterminada en el carrito.
            'telefono'  => ['nullable', 'digits:10'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'telefono.digits' => 'El teléfono debe tener 10 dígitos (por ejemplo 3101234567).',
            'direccion.max'   => 'La dirección no puede pasar de 255 caracteres.',
            'email.unique'    => 'Ese correo ya está registrado en otra cuenta.',
        ];
    }
}
