<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Requests\DeleteBookRequest;
use App\Http\Requests\BlockUserRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Actions\Admin\BlockUserAction;
use App\Actions\Admin\UnblockUserAction;
use App\Actions\Admin\GetBlockedUsersAction;

class AdminController extends Controller
{
    public function addBook(CreateBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());

        return response()->json([
            'message' => 'Книга успешно добавлена',
            'book' => new BookResource($book)
        ], 201);
    }

    public function updateBook(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $book->update($request->validated());

        return response()->json([
            'message' => 'Книга успешно обновлена',
            'book' => new BookResource($book)
        ]);
    }

    public function deleteBook(DeleteBookRequest $request, Book $book): JsonResponse
    {
        $book->delete();

        return response()->json([
            'message' => 'Книга успешно удалена'
        ]);
    }

    public function getAllBooks(): JsonResponse
    {
        $books = Book::withCount(['activeRentals', 'inReadingLists'])
            ->orderBy('title')
            ->get();

        return response()->json([
            'message' => 'Список всех книг (администратор)',
            'books' => $books->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'year' => $book->year,
                    'available_copies' => $book->available_copies,
                    'actually_available' => $book->actually_available_copies,
                    'active_rentals_count' => $book->active_rentals_count,
                    'in_reading_lists_count' => $book->in_reading_lists_count,
                    'created_at' => $book->created_at->toDateTimeString(),
                    'updated_at' => $book->updated_at->toDateTimeString(),
                ];
            })
        ]);
    }

    public function getStats(): JsonResponse
    {
        $totalBooks = Book::count();
        $availableBooks = Book::where('available_copies', '>', 0)->count();
        $totalRentals = Rental::whereNull('returned_at')->count();
        $blockedUsers = User::where('is_blocked', true)->count();
        $totalUsers = User::count();

        $popularBooks = Book::withCount(['activeRentals', 'inReadingLists'])
            ->orderBy('active_rentals_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'rentals_count' => $book->active_rentals_count,
                    'reading_lists_count' => $book->in_reading_lists_count,
                ];
            });

        return response()->json([
            'message' => 'Статистика библиотеки',
            'stats' => [
                'total_books' => $totalBooks,
                'available_books' => $availableBooks,
                'active_rentals' => $totalRentals,
                'total_users' => $totalUsers,
                'blocked_users' => $blockedUsers,
            ],
            'popular_books' => $popularBooks
        ]);
    }

    public function blockUser(
        BlockUserRequest $request,
        User $user,
        BlockUserAction $action
    ): JsonResponse {
        $result = $action->execute(
            $user,
            $request->validated()['reason'],
            auth()->id()
        );

        return response()->json([
            'message' => 'Пользователь успешно заблокирован',
            'user' => $result['user'],
            'active_rentals_count' => $result['active_rentals_count'],
            'active_rentals' => $result['active_rentals'],
            'blocked_by_admin' => auth()->user()->name,
        ]);
    }

    public function unblockUser(User $user, UnblockUserAction $action): JsonResponse
    {
        $result = $action->execute($user);

        return response()->json([
            'message' => 'Пользователь успешно разблокирован',
            'user' => $result,
        ]);
    }

    public function getBlockedUsers(GetBlockedUsersAction $action): JsonResponse
    {
        $result = $action->execute();

        return response()->json([
            'message' => 'Список заблокированных пользователей',
            'blocked_users' => $result['blocked_users'],
            'total_blocked' => $result['total_blocked']
        ]);
    }

}
