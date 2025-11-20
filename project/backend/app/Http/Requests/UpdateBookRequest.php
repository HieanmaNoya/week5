<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        $currentYear = date('Y');

        return [
            'title' => 'sometimes|required|string|min:2|max:150',
            'author' => 'sometimes|required|string|min:3|max:100',
            'description' => 'sometimes|required|string|min:10',
            'year' => "sometimes|required|integer|min:1500|max:{$currentYear}",
            'available_copies' => 'sometimes|required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Название книги обязательно для заполнения.',
            'title.min' => 'Название книги должно содержать не менее 2 символов.',
            'author.required' => 'Автор книги обязателен для заполнения.',
            'author.min' => 'Имя автора должно содержать не менее 3 символов.',
            'description.min' => 'Описание должно содержать не менее 10 символов.',
            'year.min' => 'Год издания не может быть меньше 1500.',
            'year.max' => 'Год издания не может быть больше текущего.',
            'available_copies.min' => 'Количество доступных копий должно быть не менее 1.',
        ];
    }
}
