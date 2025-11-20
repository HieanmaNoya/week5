<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlockUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'reason' => 'required|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'reason.required' => 'Причина блокировки обязательна для заполнения',
            'reason.string' => 'Причина блокировки должна быть строкой',
            'reason.max' => 'Причина блокировки не должна превышать 500 символов',
        ];
    }
}
