<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ListingController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of listings.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $category = $request->input('category');

        $listings = Listing::query()
            ->active()
            ->search($search)
            ->byCategory($category)
            ->with('user')
            ->latest()
            ->paginate(12);

        $categories = [
            'programming',
            'design',
            'writing',
            'music',
            'cooking',
            'languages',
            'fitness',
            'tutoring',
            'handyman',
            'other',
        ];

        return view('listings.index', [
            'listings' => $listings,
            'categories' => $categories,
            'search' => $search,
            'category' => $category,
        ]);
    }

    /**
     * Show the form for creating a new listing.
     */
    public function create()
    {
        $categories = [
            'programming',
            'design',
            'writing',
            'music',
            'cooking',
            'languages',
            'fitness',
            'tutoring',
            'handyman',
            'other',
        ];

        return view('listings.create', ['categories' => $categories]);
    }

    /**
     * Store a newly created listing in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10|max:2000',
            'offered_skill' => 'required|string|max:255',
            'wanted_skill' => 'required|string|max:255',
        ]);

        $validated['user_id'] = auth()->id();

        $listing = Listing::create($validated);

        return redirect()->route('listings.show', $listing)
                        ->with('success', 'Sludinājums izveidots veiksmīgi!');
    }

    /**
     * Display the specified listing.
     */
    public function show(Listing $listing)
    {
        $listing->load('user');

        return view('listings.show', [
            'listing' => $listing,
        ]);
    }

    /**
     * Show the form for editing the listing.
     */
    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);

        $categories = [
            'programming',
            'design',
            'writing',
            'music',
            'cooking',
            'languages',
            'fitness',
            'tutoring',
            'handyman',
            'other',
        ];

        return view('listings.edit', [
            'listing' => $listing,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified listing in storage.
     */
    public function update(Request $request, Listing $listing)
    {
        $this->authorize('update', $listing);

        $validated = $request->validate([
            'category' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10|max:2000',
            'offered_skill' => 'required|string|max:255',
            'wanted_skill' => 'required|string|max:255',
            'status' => 'required|in:active,completed,inactive',
        ]);

        $listing->update($validated);

        return redirect()->route('listings.show', $listing)
                        ->with('success', 'Sludinājums atjaunināts veiksmīgi!');
    }

    /**
     * Remove the specified listing.
     */
    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);

        $listing->delete();

        return redirect()->route('listings.index')
                        ->with('success', 'Sludinājums dzēsts veiksmīgi!');
    }

    /**
     * Search listings.
     */
    public function search(Request $request)
    {
        return $this->index($request);
    }
}
