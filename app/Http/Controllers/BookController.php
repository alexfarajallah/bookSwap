<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['owner', 'author', 'genres']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhereHas('author', function ($q2) use ($search) {
                    $q2->where('name', 'like', "%{$search}%");
                }
                );
            });
        }

        // Filter by genre
        if ($request->filled('genre')) {
            $query->whereHas('genres', function ($q) use ($request) {
                $q->where('genres.id', $request->genre);
            });
        }

        // Filter by condition
        if ($request->filled('condition') && $request->condition !== 'Any Condition') {
            $query->where('condition', $request->condition);
        }

        // Filter by availability
        if ($request->boolean('available')) {
            $query->where('is_available', true);
        }

        // Sorting
        $sort = $request->get('sort', 'newest');
        match ($sort) {
                'oldest' => $query->oldest(),
                'title_asc' => $query->orderBy('title', 'asc'),
                'title_desc' => $query->orderBy('title', 'desc'),
                default => $query->latest(),
            };

        $books = $query->paginate(12)->withQueryString();
        $genres = Genre::where('is_active', true)->get();

        return view('books.index', compact('books', 'genres'));
    }

    public function show(Book $book)
    {
        $book->load(['owner', 'author', 'genres']);

        $relatedBooks = Book::with(['author'])
            ->where('id', '!=', $book->id)
            ->where('is_available', true)
            ->whereHas('genres', function ($q) use ($book) {
            $q->whereIn('genres.id', $book->genres->pluck('id'));
        })
            ->take(4)
            ->get();

        return view('books.show', compact('book', 'relatedBooks'));
    }
}
