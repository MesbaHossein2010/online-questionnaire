<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Fmu extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'notes',
    ];

    public function forms()
    {
        return $this->hasMany(Form::class);
    }
}
