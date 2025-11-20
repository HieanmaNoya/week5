<?php

namespace App\Actions\Reader;

use App\Actions\Action;
use App\Models\Book;
use App\Models\User;
use App\Exceptions\BookAlreadyInReadingListException;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Auth\Authenticatable;

class AddToReadingListAction extends Action
{
    public function execute(Authenticatable $user, Book $book): JsonResponse
    {
        $user = User::find($user->id);

        if ($user->readingList()->where('book_id', $book->id)->exists()) {
            throw new BookAlreadyInReadingListException($book->id);
        }

        $user->readingList()->attach($book->id);

        return response()->json([
            'message' => 'Книга добавлена в список для чтения',
            'book' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
            ]
        ]);
    }
}
