<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:255',
            'message' => 'required|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введіть ваше ім’я.',
            'email.required' => 'Введіть email.',
            'email.email' => 'Некоректний формат email.',
            'message.required' => 'Введіть повідомлення.',
        ];
    }
}