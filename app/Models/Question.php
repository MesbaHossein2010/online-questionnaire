<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    // Allowed question types — keep in sync with migration enum
    public const VALID_TYPES = [
        'radio',
        'checkbox',
        'text',
        'textarea',
        'number',
        'star',
        'select',
        'date',
        'time',
        'email',
        'priority_rearrange',
    ];

    protected $fillable = [
        'form_id',
        'type',
        'text',
        'options',
        'order',
        'is_required',
    ];

    protected $guarded = ['id', 'form_id'];

    protected $casts = [
        'type' => 'string',
        'options' => 'array',
        'is_required' => 'boolean',
    ];

    public function form()
    {
        return $this->belongsTo(Form::class);
    }

    public function answers()
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Duplicate this question at a new position.
     */
    public function duplicate(int $position): static
    {
        $new = $this->replicate();
        $new->order = $position;
        $new->save();

        // Shift existing questions down
        $this->form->questions()
            ->where('order', '>=', $position)
            ->where('id', '!=', $this->id)
            ->increment('order');

        return $new;
    }

    /**
     * Move question to a new position.
     */
    public function moveTo(int $position): void
    {
        $oldPosition = $this->order;

        if ($position === $oldPosition) {
            return;
        }

        $query = $this->form->questions()->where('id', '!=', $this->id);

        if ($position < $oldPosition) {
            // Moving up: shift questions in [position, oldPosition) down
            $query->whereBetween('order', [$position, $oldPosition - 1])->increment('order');
        } else {
            // Moving down: shift questions in (oldPosition, position] up
            $query->whereBetween('order', [$oldPosition + 1, $position])->decrement('order');
        }

        $this->order = $position;
        $this->save();
    }
}