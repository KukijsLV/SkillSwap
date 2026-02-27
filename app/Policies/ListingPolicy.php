<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    /**
     * Determine if the user can view the listing.
     */
    public function view(User $user, Listing $listing): bool
    {
        return true;
    }

    /**
     * Determine if the user can create a listing.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine if the user can update the listing.
     */
    public function update(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id;
    }

    /**
     * Determine if the user can delete the listing.
     */
    public function delete(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id;
    }
}
