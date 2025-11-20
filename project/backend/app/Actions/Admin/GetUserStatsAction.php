<?php

namespace App\Actions\Admin;

use App\Models\Book;
use App\Models\Rental;
use App\Models\User;

class GetUserStatsAction
{
    public function execute(): array
    {
        $totalBooks = Book::count();
        $availableBooks = Book::where('available_copies', '>', 0)->count();
        $totalRentals = Rental::whereNull('returned_at')->count();
        $blockedUsers = User::where('is_blocked', true)->count();
        $totalUsers = User::count();

        return [
            'total_books' => $totalBooks,
            'available_books' => $availableBooks,
            'active_rentals' => $totalRentals,
            'total_users' => $totalUsers,
            'blocked_users' => $blockedUsers,
        ];
    }
}
