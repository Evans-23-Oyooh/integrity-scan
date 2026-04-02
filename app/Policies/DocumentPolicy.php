<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Document;

class DocumentPolicy
{
    /**
     * Determine if user can view the document
     */
    public function view(User $user, Document $document): bool
    {
        return $user->id === $document->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can create documents
     */
    public function create(User $user): bool
    {
        if (!$user->isSubscriptionActive() && $user->subscription_plan !== 'free') {
            return false;
        }

        $plan = $user->activePlan();
        if (!$plan) {
            return true; // Free plan users can create
        }

        $usage = $user->planUsage();
        if ($plan->max_documents === -1) {
            return true; // Unlimited
        }

        return $usage['docs_used'] < $usage['docs_max'];
    }

    /**
     * Determine if user can update the document
     */
    public function update(User $user, Document $document): bool
    {
        return $user->id === $document->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can delete the document
     */
    public function delete(User $user, Document $document): bool
    {
        return $user->id === $document->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can restore the document
     */
    public function restore(User $user, Document $document): bool
    {
        return $user->id === $document->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can permanently delete the document
     */
    public function forceDelete(User $user, Document $document): bool
    {
        return $user->isAdmin();
    }
}
