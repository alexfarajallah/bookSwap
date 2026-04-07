<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminContentController extends Controller
{
    public function index()
    {
        $genres = Genre::withCount('books')->orderBy('name')->get();
        $authors = Author::withCount('books')->orderBy('name')->get();
        return view('admin.content.index', compact('genres', 'authors'));
    }

    // Genre CRUD
    public function storeGenre(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:genres,name',
            'description' => 'nullable|string|max:500',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        Genre::create($validated);
        return back()->with('success', 'Genre created successfully.');
    }

    public function updateGenre(Request $request, Genre $genre)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:genres,name,' . $genre->id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);
        $validated['slug'] = Str::slug($validated['name']);
        $genre->update($validated);
        return back()->with('success', 'Genre updated.');
    }

    public function destroyGenre(Genre $genre)
    {
        $genre->delete();
        return back()->with('success', 'Genre deleted.');
    }

    // Author CRUD
    public function storeAuthor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'country' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
        ]);
        Author::create($validated);
        return back()->with('success', 'Author created successfully.');
    }

    public function updateAuthor(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'country' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
        ]);
        $author->update($validated);
        return back()->with('success', 'Author updated.');
    }

    public function destroyAuthor(Author $author)
    {
        $author->delete();
        return back()->with('success', 'Author deleted.');
    }
}
