<?php

namespace App\Actions\Reader;

use App\Actions\Action;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Auth\Authenticatable;

class RemoveFromReadingListAction extends Action
{
    public function execute(Authenticatable $user, Book $book): JsonResponse
    {
        $user = User::find($user->id);
        $user->readingList()->detach($book->id);

        return response()->json([
            'message' => 'Книга удалена из списка для чтения'
        ]);
    }
}
