<?php

namespace App\Policies;

use App\Models\Text;
use App\Models\User;

class TextPolicy
{
    /**
     * Determine if the user can update the text.
     */
    public function update(User $user, Text $text): bool
    {
        return $user->id === $text->user_id;
    }

    /**
     * Determine if the user can delete the text.
     */
    public function delete(User $user, Text $text): bool
    {
        return $user->id === $text->user_id;
    }
}
