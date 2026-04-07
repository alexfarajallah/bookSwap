<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_user_id', 'author_id', 'title', 'isbn', 'language',
        'publication_date', 'condition', 'description', 'cover_image',
        'city', 'is_available', 'swap_preference',
    ];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'publication_date' => 'date',
        ];
    }

    public function owner()
    {
        return $this->belongsTo(User::class , 'owner_user_id');
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function genres()
    {
        return $this->belongsToMany(Genre::class , 'book_genre');
    }

    public function wishlistedBy()
    {
        return $this->belongsToMany(User::class , 'wishlists')->withTimestamps();
    }

    public function swapRequests()
    {
        return $this->hasMany(SwapRequest::class , 'requested_book_id');
    }
}
