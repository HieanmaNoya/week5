<?php

namespace App\Actions\Admin;

use App\Models\User;

class GetBlockedUsersAction
{
    public function execute(): array
    {
        $blockedUsers = User::where('is_blocked', true)
            ->with('blockedByAdmin')
            ->withCount('activeRentals')
            ->orderBy('blocked_at', 'desc')
            ->get();

        return [
            'blocked_users' => $blockedUsers->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'surname' => $user->surname,
                    'email' => $user->email,
                    'blocked_at' => $user->blocked_at->toDateTimeString(),
                    'block_reason' => $user->block_reason,
                    'blocked_by_admin' => $user->blockedByAdmin ? $user->blockedByAdmin->name : null,
                    'active_rentals_count' => $user->active_rentals_count,
                    'blocked_days' => $user->blocked_at->diffInDays(now()),
                ];
            })->toArray(),
            'total_blocked' => $blockedUsers->count()
        ];
    }
}
