<?php

namespace App\Actions\Admin;

use App\Models\User;
use App\Exceptions\UserNotBlockedException;

class UnblockUserAction
{
    public function execute(User $user): array
    {
        if (!$user->is_blocked) {
            throw new UserNotBlockedException($user->id);
        }

        $user->update([
            'is_blocked' => false,
            'blocked_at' => null,
            'block_reason' => null,
            'blocked_by' => null,
        ]);

        return [
            'id' => $user->id,
            'name' => $user->name,
            'surname' => $user->surname,
            'email' => $user->email,
            'unblocked_at' => now()->toDateTimeString(),
        ];
    }
}
