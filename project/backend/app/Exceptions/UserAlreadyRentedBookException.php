<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class UserAlreadyRentedBookException extends Exception
{
    protected $bookId;

    public function __construct($bookId, $message = "Вы уже арендовали эту книгу")
    {
        parent::__construct($message);
        $this->bookId = $bookId;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'book_id' => $this->bookId,
            'error_code' => 'USER_ALREADY_RENTED_BOOK'
        ], 409);
    }
}
