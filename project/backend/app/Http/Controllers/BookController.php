<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(): JsonResponse
    {
        $books = Book::where('available_copies', '>', 0)
            ->orderBy('title')
            ->get();

        return response()->json([
            'message' => 'Список доступных книг',
            'books' => BookResource::collection($books)
        ]);
    }
}
