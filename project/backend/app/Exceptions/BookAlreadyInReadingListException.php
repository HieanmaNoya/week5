<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class BookAlreadyInReadingListException extends Exception
{
    protected $bookId;

    public function __construct($bookId, $message = "Книга уже в вашем списке для чтения")
    {
        parent::__construct($message);
        $this->bookId = $bookId;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'book_id' => $this->bookId,
            'error_code' => 'BOOK_ALREADY_IN_READING_LIST'
        ], 409);
    }
}
