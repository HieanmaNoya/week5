<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use App\Actions\Reader\AddToReadingListAction;
use App\Actions\Reader\RemoveFromReadingListAction;
use App\Actions\Reader\GetReadingListAction;
use App\Actions\Reader\RentBookAction;
use App\Actions\Reader\GetRentalHistoryAction;

class ReaderController extends Controller
{
    public function addToReadingList(
        Book $book,
        AddToReadingListAction $action
    ): JsonResponse {
        return $action->execute(auth()->user(), $book);
    }

    public function removeFromReadingList(
        Book $book,
        RemoveFromReadingListAction $action
    ): JsonResponse {
        return $action->execute(auth()->user(), $book);
    }

    public function getReadingList(GetReadingListAction $action): JsonResponse
    {
        return $action->execute(auth()->user());
    }

    public function rentBook(Book $book, RentBookAction $action): JsonResponse
    {
        return $action->execute(auth()->user(), $book);
    }

    public function getRentalHistory(GetRentalHistoryAction $action): JsonResponse
    {
        return $action->execute(auth()->user());
    }
}
