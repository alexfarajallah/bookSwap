<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SwapRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'requester_user_id', 'owner_user_id', 'requested_book_id',
        'offered_book_id', 'message', 'status', 'requested_at', 'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function requester()
    {
        return $this->belongsTo(User::class , 'requester_user_id');
    }

    public function owner()
    {
        return $this->belongsTo(User::class , 'owner_user_id');
    }

    public function requestedBook()
    {
        return $this->belongsTo(Book::class , 'requested_book_id');
    }

    public function offeredBook()
    {
        return $this->belongsTo(Book::class , 'offered_book_id');
    }
}
