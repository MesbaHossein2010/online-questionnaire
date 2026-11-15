<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class Fmu extends Model implements MustVerifyEmail
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'notes',
        'email_verified_at',
    ];

    // Token hashes are set server-side only — never mass-assignable
    protected $guarded = ['token_hash', 'token_expires_at', 'email_verification_hash'];

    protected $casts = [
        'token_expires_at' => 'datetime',
    ];

    public function forms()
    {
        return $this->hasMany(Form::class);
    }

    /**
     * MustVerifyEmail implementation.
     * No real mail server: token is shown on the verify page instead.
     */
    public function hasVerifiedEmail(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function markEmailAsVerified(): bool
    {
        if ($this->email_verified_at) {
            return false;
        }
        return $this->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }

    public function sendEmailVerificationNotification(): void
    {
        // No mail server. Token is stored in DB; user sees it on verify page.
    }

    public function getEmailForVerification(): ?string
    {
        return $this->email;
    }
}