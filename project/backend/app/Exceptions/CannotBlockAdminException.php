<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class CannotBlockAdminException extends Exception
{
    public function __construct(int $userId)
    {
        parent::__construct("Невозможно заблокировать администратора #{$userId}", 403);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'error' => [
                'code' => 'cannot_block_admin',
                'message' => $this->getMessage(),
                'details' => [
                    'suggestion' => 'Блокировка администраторов запрещена системой'
                ]
            ]
        ], $this->getCode());
    }
}
