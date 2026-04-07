<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $books = $request->user()->wishlistedBooks()->with(['author', 'owner', 'genres'])->latest('wishlists.created_at')->paginate(12);
        return view('wishlist.index', compact('books'));
    }

    public function toggle(Request $request, Book $book)
    {
        $user = $request->user();
        $exists = $user->wishlistedBooks()->where('book_id', $book->id)->exists();

        if ($exists) {
            $user->wishlistedBooks()->detach($book->id);
            return back()->with('success', 'Removed from wishlist.');
        }
        else {
            $user->wishlistedBooks()->attach($book->id);
            return back()->with('success', 'Added to wishlist!');
        }
    }
}
