<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Form;

class FormPolicy
{
    /**
     * Determine if user can view the form
     */
    public function view(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can create forms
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
        if ($plan->max_forms === -1) {
            return true; // Unlimited
        }

        return $usage['forms_used'] < $usage['forms_max'];
    }

    /**
     * Determine if user can update the form
     */
    public function update(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can delete the form
     */
    public function delete(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can view form responses
     */
    public function viewResponses(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can export form responses
     */
    public function exportResponses(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can toggle form status
     */
    public function toggleStatus(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can restore the form
     */
    public function restore(User $user, Form $form): bool
    {
        return $user->id === $form->user_id || $user->isAdmin();
    }

    /**
     * Determine if user can permanently delete the form
     */
    public function forceDelete(User $user, Form $form): bool
    {
        return $user->isAdmin();
    }
}
