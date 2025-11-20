<?php

namespace App\Actions\Admin;

use App\Models\User;
use App\Exceptions\UserAlreadyBlockedException;
use App\Exceptions\CannotBlockAdminException;

class BlockUserAction
{
    public function execute(User $user, string $reason, int $adminId): array
    {
        if ($user->isAdmin()) {
            throw new CannotBlockAdminException($user->id);
        }

        if ($user->is_blocked) {
            throw new UserAlreadyBlockedException($user->id);
        }

        $user->update([
            'is_blocked' => true,
            'blocked_at' => now(),
            'block_reason' => $reason,
            'blocked_by' => $adminId,
        ]);

        $activeRentals = $user->activeRentals;

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'surname' => $user->surname,
                'email' => $user->email,
                'blocked_at' => $user->blocked_at->toDateTimeString(),
                'block_reason' => $user->block_reason,
            ],
            'active_rentals_count' => $activeRentals->count(),
            'active_rentals' => $activeRentals->map(function ($rental) {
                return [
                    'id' => $rental->id,
                    'book_title' => $rental->book->title,
                    'rented_at' => $rental->rented_at->toDateTimeString(),
                ];
            })->toArray()
        ];
    }
}
