<?php

namespace App\Actions\Reader;

use App\Actions\Action;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\Auth\Authenticatable;

class GetRentalHistoryAction extends Action
{
    public function execute(Authenticatable $user): JsonResponse
    {
        $user = User::find($user->id);

        $rentals = $user->rentalHistory()->get();

        return response()->json([
            'message' => 'История ваших аренд',
            'rentals' => $rentals->map(function ($rental) {
                return [
                    'id' => $rental->id,
                    'book' => [
                        'id' => $rental->book->id,
                        'title' => $rental->book->title,
                        'author' => $rental->book->author,
                    ],
                    'rented_at' => $rental->rented_at->toDateTimeString(),
                    'returned_at' => $rental->returned_at?->toDateTimeString(),
                    'status' => $rental->isActive() ? 'активна' : 'возвращена',
                ];
            })
        ]);
    }
}
