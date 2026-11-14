<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'fmu_id',
        'title',
        'description',
        'max_time',
        'unique_link',
        'is_active',
    ];

    // Prevent mass assignment of id, fmu_id from user input
    protected $guarded = ['id', 'fmu_id'];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function fmu()
    {
        return $this->belongsTo(Fmu::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class)->orderBy('order');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }
}