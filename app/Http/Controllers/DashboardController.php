<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $stats = [
            'total_books' => $user->books()->count(),
            'active_swaps' => SwapRequest::where(function ($q) use ($user) {
            $q->where('requester_user_id', $user->id)
                ->orWhere('owner_user_id', $user->id);
        })->where('status', 'pending')->count(),
            'wishlist_count' => $user->wishlistedBooks()->count(),
            'completed_swaps' => SwapRequest::where(function ($q) use ($user) {
            $q->where('requester_user_id', $user->id)
                ->orWhere('owner_user_id', $user->id);
        })->whereIn('status', ['completed', 'accepted'])->count(),
        ];

        $recentBooks = $user->books()->with('author')->latest()->take(4)->get();

        $recentSwaps = SwapRequest::with(['requester', 'owner', 'requestedBook'])
            ->where(function ($q) use ($user) {
            $q->where('requester_user_id', $user->id)
                ->orWhere('owner_user_id', $user->id);
        })
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentBooks', 'recentSwaps'));
    }
}
