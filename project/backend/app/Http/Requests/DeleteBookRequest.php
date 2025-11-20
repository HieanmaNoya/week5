<?php

namespace App\Http\Requests;

use App\Models\Book;
use Illuminate\Foundation\Http\FormRequest;

class DeleteBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'confirmation' => 'sometimes|boolean',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $book = $this->route('book');

            if ($book instanceof Book) {
                $activeRentals = $book->activeRentals()->count();

                if ($activeRentals > 0) {
                    $validator->errors()->add(
                        'book',
                        "Невозможно удалить книгу. Есть активные аренды ($activeRentals)."
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'book' => 'Невозможно удалить книгу. Есть активные аренды.',
        ];
    }
}
