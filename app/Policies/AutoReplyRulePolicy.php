<?php

namespace App\Policies;

use App\Models\AutoReplyRule;
use App\Models\User;

class AutoReplyRulePolicy
{
    public function update(User $user, AutoReplyRule $autoReplyRule): bool
    {
        return $autoReplyRule->device->user_id === $user->id || $user->isAdmin();
    }

    public function delete(User $user, AutoReplyRule $autoReplyRule): bool
    {
        return $autoReplyRule->device->user_id === $user->id || $user->isAdmin();
    }
}
