<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'city', 'avatar', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function books()
    {
        return $this->hasMany(Book::class , 'owner_user_id');
    }

    public function wishlistedBooks()
    {
        return $this->belongsToMany(Book::class , 'wishlists')->withTimestamps();
    }

    public function sentSwapRequests()
    {
        return $this->hasMany(SwapRequest::class , 'requester_user_id');
    }

    public function receivedSwapRequests()
    {
        return $this->hasMany(SwapRequest::class , 'owner_user_id');
    }
}
