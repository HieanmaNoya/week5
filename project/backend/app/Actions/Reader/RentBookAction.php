<?php

namespace App\Actions\Reader;

use App\Actions\Action;
use App\Models\Book;
use App\Models\Rental;
use App\Models\User;
use App\Exceptions\BookNotAvailableException;
use App\Exceptions\UserAlreadyRentedBookException;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Auth\Authenticatable;

class RentBookAction extends Action
{
    public function execute(Authenticatable $user, Book $book): JsonResponse
    {
        $user = User::find($user->id);

        if (!$book->isAvailable()) {
            throw new BookNotAvailableException($book->id);
        }

        $activeRental = Rental::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereNull('returned_at')
            ->exists();

        if ($activeRental) {
            throw new UserAlreadyRentedBookException($book->id);
        }

        $rental = Rental::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rented_at' => now(),
        ]);

        return response()->json([
            'message' => 'Книга успешно арендована',
            'rental' => [
                'id' => $rental->id,
                'book_title' => $book->title,
                'author' => $book->author,
                'rented_at' => $rental->rented_at->toDateTimeString(),
            ]
        ]);
    }
}
