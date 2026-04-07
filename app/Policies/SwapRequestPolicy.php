<?php

namespace App\Policies;

use App\Models\SwapRequest;
use App\Models\User;

class SwapRequestPolicy
{
    public function cancel(User $user, SwapRequest $swapRequest): bool
    {
        return $user->id === $swapRequest->requester_user_id;
    }

    public function respond(User $user, SwapRequest $swapRequest): bool
    {
        return $user->id === $swapRequest->owner_user_id;
    }
}
