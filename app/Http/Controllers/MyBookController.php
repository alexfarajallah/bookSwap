<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MyBookController extends Controller
{
    public function index(Request $request)
    {
        $books = $request->user()->books()->with(['author', 'genres'])->latest()->paginate(10);
        return view('my-books.index', compact('books'));
    }

    public function create()
    {
        $authors = Author::orderBy('name')->get();
        $genres = Genre::where('is_active', true)->orderBy('name')->get();
        return view('my-books.form', compact('authors', 'genres'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'isbn' => 'nullable|string|max:20',
            'language' => 'required|string|max:50',
            'publication_date' => 'nullable|date',
            'condition' => 'required|in:New,Like New,Good,Fair',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|image|max:2048',
            'city' => 'nullable|string|max:100',
            'swap_preference' => 'nullable|string|max:255',
            'genres' => 'required|array|min:1',
            'genres.*' => 'exists:genres,id',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $validated['owner_user_id'] = $request->user()->id;
        $validated['is_available'] = true;

        $book = Book::create(collect($validated)->except('genres')->toArray());
        $book->genres()->attach($validated['genres']);

        return redirect()->route('my-books.index')->with('success', 'Book listed successfully!');
    }

    public function edit(Book $book)
    {
        if (auth()->id() !== $book->owner_user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }
        $authors = Author::orderBy('name')->get();
        $genres = Genre::where('is_active', true)->orderBy('name')->get();
        return view('my-books.form', compact('book', 'authors', 'genres'));
    }

    public function update(Request $request, Book $book)
    {
        if (auth()->id() !== $book->owner_user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'isbn' => 'nullable|string|max:20',
            'language' => 'required|string|max:50',
            'publication_date' => 'nullable|date',
            'condition' => 'required|in:New,Like New,Good,Fair',
            'description' => 'nullable|string|max:2000',
            'cover_image' => 'nullable|image|max:2048',
            'city' => 'nullable|string|max:100',
            'is_available' => 'boolean',
            'swap_preference' => 'nullable|string|max:255',
            'genres' => 'required|array|min:1',
            'genres.*' => 'exists:genres,id',
        ]);

        if ($request->hasFile('cover_image')) {
            if ($book->cover_image) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $book->update(collect($validated)->except('genres')->toArray());
        $book->genres()->sync($validated['genres']);

        return redirect()->route('my-books.index')->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        if (auth()->id() !== $book->owner_user_id && auth()->user()->role !== 'admin') {
            abort(403);
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('my-books.index')->with('success', 'Book removed successfully!');
    }
}
