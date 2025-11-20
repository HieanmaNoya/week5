<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'year',
        'available_copies',
    ];

    public function usersInReadingList()
    {
        return $this->belongsToMany(User::class, 'reading_lists')
            ->withTimestamps();
    }

    public function usersRented()
    {
        return $this->belongsToMany(User::class, 'rentals')
            ->withPivot('rented_at', 'returned_at')
            ->withTimestamps();
    }

    public function inReadingLists()
    {
        return $this->belongsToMany(User::class, 'reading_lists');
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function activeRentals()
    {
        return $this->rentals()->whereNull('returned_at');
    }

    public function isAvailable(): bool
    {
        return $this->available_copies > $this->activeRentals()->count();
    }

    public function getActuallyAvailableCopiesAttribute(): int
    {
        $rentedCount = $this->activeRentals()->count();
        return max(0, $this->available_copies - $rentedCount);
    }
}
