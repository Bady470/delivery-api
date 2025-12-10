<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        $rules = [
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,operador,camionero,cliente',
        ];

        if ($this->role === 'camionero') {
            $rules = array_merge($rules, [
                'doc' => 'required|string|max:20',
                'nombre' => 'required|string|max:50',
                'apellido' => 'required|string|max:50',
                'fecha_nac' => 'required|date',
                'licencia' => 'required|string|max:20',
                'telefono' => 'required|string|max:20',
            ]);
        }

        return $rules;
    }
}
