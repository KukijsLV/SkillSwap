<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    /**
     * Store a newly created message in storage.
     */
    public function store(Request $request, Listing $listing)
    {
        $validated = $request->validate([
            'body' => 'required|string|min:1|max:2000',
        ]);

        $message = $listing->messages()->create([
            'body' => $validated['body'],
        ]);

        return redirect()->route('listings.show', $listing)
                        ->with('success', 'Message posted!');
    }

    /**
     * Get all messages for a listing.
     */
    public function conversations()
    {
        $messages = Message::with('listing')
                           ->latest()
                           ->paginate(20);

        return view('messages.conversations', [
            'messages' => $messages,
        ]);
    }

    /**
     * Get messages for a specific listing.
     */
    public function thread(Listing $listing, $otherUserId = null)
    {
        $messages = Message::where('listing_id', $listing->id)
                           ->with('sender', 'recipient')
                           ->orderBy('created_at')
                           ->get();

        return view('messages.thread', [
            'listing' => $listing,
            'messages' => $messages,
        ]);
    }

    /**
     * Mark a message as read.
     */
    public function markAsRead(Message $message)
    {
        $message->markAsRead();
        return response()->json(['success' => true]);
    }

    /**
     * Delete a message.
     */
    public function destroy(Message $message)
    {
        $listing = $message->listing;
        $message->delete();

        return redirect()->back()
                        ->with('success', 'Message deleted!');
    }
}
