<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredBooks = Book::with(['owner', 'author', 'genres'])
            ->where('is_available', true)
            ->latest()
            ->take(8)
            ->get();

        $genres = Genre::where('is_active', true)->get();

        return view('home', compact('featuredBooks', 'genres'));
    }
}
