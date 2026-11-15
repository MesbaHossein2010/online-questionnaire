<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fmu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'notes',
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
}