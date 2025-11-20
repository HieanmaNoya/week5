<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class BookNotAvailableException extends Exception
{
    protected $bookId;

    public function __construct($bookId, $message = "Книга недоступна для аренды")
    {
        parent::__construct($message);
        $this->bookId = $bookId;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'book_id' => $this->bookId,
            'error_code' => 'BOOK_NOT_AVAILABLE'
        ], 409);
    }
}
