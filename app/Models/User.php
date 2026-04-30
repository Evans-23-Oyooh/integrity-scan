<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\SubscriptionPlan;
use App\Models\Document;
use App\Models\Form;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'email_verification_code',
        'email_verification_code_expires_at',
    ];

    protected $guarded = [
        'id',
        'role',
        'two_factor_secret',
        'email_verification_code',
        'email_verification_code_expires_at',
        'email_verified',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at'                  => 'datetime',
            'email_verification_code_expires_at' => 'datetime',
            'email_verified'                     => 'boolean',
            'two_factor_enabled'                 => 'boolean',
            'password'                           => 'hashed',
            'subscription_starts_at'             => 'datetime',
            'subscription_ends_at'               => 'datetime',
            'last_login_at'                      => 'datetime',
        ];
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if email is verified
     */
    public function isEmailVerified(): bool
    {
        return (bool) $this->email_verified;
    }

    public function isSubscriptionActive(): bool
    {
        if (!$this->subscription_plan || $this->subscription_plan === 'free') {
            return false;
        }
        if ($this->subscription_starts_at && now()->lt($this->subscription_starts_at)) {
            return false;
        }
        if ($this->subscription_ends_at && now()->gt($this->subscription_ends_at)) {
            return false;
        }
        return true;
    }

    public function activePlan(): ?SubscriptionPlan
    {
        if (!$this->isSubscriptionActive()) return null;
        return SubscriptionPlan::where('slug', $this->subscription_plan)->first();
    }

    public function planUsage(): array
    {
        $plan = $this->activePlan();
        if (!$plan) return [];

        $docsUsed  = Document::where('user_id', $this->id)
                        ->where('created_at', '>=', now()->startOfMonth())->count();
        $formsUsed = Form::where('user_id', $this->id)
                        ->where('created_at', '>=', now()->startOfMonth())->count();
        $daysLeft  = $this->subscription_ends_at
                        ? (int) now()->diffInDays($this->subscription_ends_at, false)
                        : null;

        return [
            'plan_name'   => ucfirst($plan->name),
            'docs_used'   => $docsUsed,
            'docs_max'    => $plan->max_documents,   // -1 = unlimited
            'forms_used'  => $formsUsed,
            'forms_max'   => $plan->max_forms,        // -1 = unlimited
            'days_left'   => $daysLeft,
        ];
    }
}
