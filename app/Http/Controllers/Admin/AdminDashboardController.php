<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\SwapRequest;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_books' => Book::count(),
            'active_listings' => Book::where('is_available', true)->count(),
            'total_swaps' => SwapRequest::count(),
            'pending_swaps' => SwapRequest::where('status', 'pending')->count(),
            'completed_swaps' => SwapRequest::where('status', 'accepted')->count(),
        ];

        $recentUsers = User::latest()->take(5)->get();
        $recentSwaps = SwapRequest::with(['requester', 'owner', 'requestedBook'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentSwaps'));
    }
}
