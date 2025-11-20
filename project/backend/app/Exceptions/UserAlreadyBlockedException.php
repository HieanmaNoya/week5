<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class UserAlreadyBlockedException extends Exception
{
    public function __construct(int $userId)
    {
        parent::__construct("Пользователь #{$userId} уже заблокирован", 409);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'error' => [
                'code' => 'user_already_blocked',
                'message' => $this->getMessage(),
                'details' => [
                    'suggestion' => 'Пользователь уже находится в заблокированном состоянии'
                ]
            ]
        ], $this->getCode());
    }
}
