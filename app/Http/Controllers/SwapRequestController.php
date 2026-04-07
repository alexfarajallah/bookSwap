<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class SwapRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $incoming = SwapRequest::with(['requester', 'requestedBook.author', 'offeredBook.author'])
            ->where('owner_user_id', $user->id)
            ->latest()
            ->get();

        $outgoing = SwapRequest::with(['owner', 'requestedBook.author', 'offeredBook.author'])
            ->where('requester_user_id', $user->id)
            ->latest()
            ->get();

        return view('swap-requests.index', compact('incoming', 'outgoing'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'requested_book_id' => 'required|exists:books,id',
            'offered_book_id' => 'nullable|exists:books,id',
            'message' => 'nullable|string|max:500',
        ]);

        $requestedBook = Book::findOrFail($validated['requested_book_id']);

        if ($requestedBook->owner_user_id === $request->user()->id) {
            return back()->with('error', 'You cannot swap your own book.');
        }

        $exists = SwapRequest::where('requester_user_id', $request->user()->id)
            ->where('requested_book_id', $validated['requested_book_id'])
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already have a pending request for this book.');
        }

        SwapRequest::create([
            'requester_user_id' => $request->user()->id,
            'owner_user_id' => $requestedBook->owner_user_id,
            'requested_book_id' => $validated['requested_book_id'],
            'offered_book_id' => $validated['offered_book_id'] ?? null,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        return back()->with('success', 'Swap request sent!');
    }

    public function accept(SwapRequest $swapRequest)
    {
        if (auth()->id() !== $swapRequest->owner_user_id) {
            abort(403, 'You are not authorized to respond to this swap request.');
        }

        if ($swapRequest->status !== 'pending') {
            return back()->with('error', 'This swap request has already been processed.');
        }

        // Load relationships
        $swapRequest->load(['requester', 'owner', 'requestedBook', 'offeredBook']);

        $requestedBook = $swapRequest->requestedBook;
        $offeredBook = $swapRequest->offeredBook;

        // Transfer ownership of the requested book to the requester
        $requestedBook->update([
            'owner_user_id' => $swapRequest->requester_user_id,
            'is_available' => true,
        ]);

        // If there's an offered book, transfer it to the original owner
        if ($offeredBook) {
            $offeredBook->update([
                'owner_user_id' => $swapRequest->owner_user_id,
                'is_available' => true,
            ]);
        }

        // Mark the swap as completed
        $swapRequest->update([
            'status' => 'completed',
            'responded_at' => now(),
        ]);

        // Auto-reject any other pending requests for the same book
        SwapRequest::where('requested_book_id', $requestedBook->id)
            ->where('id', '!=', $swapRequest->id)
            ->where('status', 'pending')
            ->update([
                'status' => 'rejected',
                'responded_at' => now(),
            ]);

        // Redirect to the swap completed page with contact info
        return redirect()->route('swap-requests.completed', $swapRequest)
            ->with('success', 'Swap completed! Book ownership has been transferred.');
    }

    public function completed(SwapRequest $swapRequest)
    {
        // Only allow the two parties to view swap details
        if (auth()->id() !== $swapRequest->owner_user_id && auth()->id() !== $swapRequest->requester_user_id) {
            abort(403);
        }

        $swapRequest->load(['requester', 'owner', 'requestedBook.author', 'offeredBook.author']);

        // Determine who the "other party" is
        $otherUser = auth()->id() === $swapRequest->requester_user_id
            ? $swapRequest->owner
            : $swapRequest->requester;

        return view('swap-requests.completed', compact('swapRequest', 'otherUser'));
    }

    public function reject(SwapRequest $swapRequest)
    {
        if (auth()->id() !== $swapRequest->owner_user_id) {
            abort(403, 'You are not authorized to respond to this swap request.');
        }

        $swapRequest->update([
            'status' => 'rejected',
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Swap request rejected.');
    }

    public function cancel(SwapRequest $swapRequest)
    {
        if (auth()->id() !== $swapRequest->requester_user_id) {
            abort(403, 'You are not authorized to cancel this swap request.');
        }

        $swapRequest->update([
            'status' => 'cancelled',
        ]);

        return back()->with('success', 'Swap request cancelled.');
    }
}
