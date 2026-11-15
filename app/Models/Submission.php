<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_id',
        'submitted_at',
        'ip',
        'user_agent',
        'referer',
        'meta',
        'completed',
        'progress',
    ];

    protected $guarded = ['id', 'form_id'];

    protected $casts = [
        'meta' => 'array',
        'completed' => 'string',
        'submitted_at' => 'datetime',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }
}