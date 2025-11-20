<?php

namespace App\Actions\Reader;

use App\Actions\Action;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Auth\Authenticatable;

class GetReadingListAction extends Action
{
    public function execute(Authenticatable $user): JsonResponse
    {
        $user = User::find($user->id);

        $readingList = $user->readingList()
            ->orderBy('title')
            ->get();

        return response()->json([
            'message' => 'Ваш список для чтения',
            'books' => $readingList->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'year' => $book->year,
                    'available_copies' => $book->actually_available_copies,
                ];
            })
        ]);
    }
}
