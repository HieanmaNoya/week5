<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'surname',
        'email',
        'password',
        'role',
        'is_blocked',
        'blocked_at',
        'block_reason',
        'blocked_by',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_blocked' => 'boolean',
        'blocked_at' => 'datetime',
    ];

    public function readingList()
    {
        return $this->belongsToMany(Book::class, 'reading_lists')
            ->withTimestamps();
    }

    public function rentedBooks()
    {
        return $this->belongsToMany(Book::class, 'rentals')
            ->withPivot('id', 'rented_at', 'returned_at')
            ->withTimestamps();
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isReader()
    {
        return $this->role === 'reader';
    }

    public function isBlocked()
    {
        return $this->is_blocked;
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function activeRentals()
    {
        return $this->rentals()->whereNull('returned_at');
    }

    public function rentalHistory()
    {
        return $this->rentals()->with('book')->orderBy('rented_at', 'desc');
    }

    public function blockedByAdmin()
    {
        return $this->belongsTo(User::class, 'blocked_by');
    }

    public function canRentBooks(): bool
    {
        return !$this->is_blocked && $this->email_verified_at !== null;
    }

    public function getFullNameAttribute(): string
    {
        return trim($this->name . ' ' . $this->surname);
    }

    public function getStatusAttribute(): string
    {
        if ($this->is_blocked) {
            return 'заблокирован';
        }

        return $this->isAdmin() ? 'администратор' : 'читатель';
    }

    public function getBlockedDaysCountAttribute(): ?int
    {
        return $this->blocked_at ? $this->blocked_at->diffInDays(now()) : null;
    }

    public function isActive(): bool
    {
        return !$this->is_blocked && $this->email_verified_at !== null;
    }
}
