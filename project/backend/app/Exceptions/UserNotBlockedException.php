<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class UserNotBlockedException extends Exception
{
    public function __construct(int $userId)
    {
        parent::__construct("Пользователь #{$userId} не заблокирован", 409);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'error' => [
                'code' => 'user_not_blocked',
                'message' => $this->getMessage(),
                'details' => [
                    'suggestion' => 'Пользователь уже активен, разблокировка не требуется'
                ]
            ]
        ], $this->getCode());
    }
}
