<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'submission_id',
        'question_id',
        'answer_value',
    ];

    protected $guarded = ['id'];

    protected $casts = [
        'answer_value' => 'array',
    ];

    public function submission()
    {
        return $this->belongsTo(Submission::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function getAnswerAttribute()
    {
        $v = $this->answer_value;
        // Array-cast column: scalars are wrapped as [scalar] on write.
        // Unwrap single-element arrays so views see the raw value.
        if (is_array($v) && count($v) === 1 && isset($v[0])) {
            $first = $v[0];
            if (!is_array($first) && !is_object($first)) {
                return $first;
            }
        }
        return $v;
    }
}