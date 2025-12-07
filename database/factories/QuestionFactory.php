<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Question;
use App\Models\Form;

class QuestionFactory extends Factory
{
    protected $model = Question::class;

    public function definition()
    {
        $types = ['radio', 'checkbox', 'text', 'textarea', 'number',
                'star', 'select', 'date', 'time', 'email', 'priority_rearrange'];

        return [
            'form_id' => Form::factory(),
            'type' => $this->faker->randomElement($types),
            'text' => $this->faker->sentence,
            'options' => $this->faker->optional()->randomElements(['Option A','Option B','Option C','Option D'], 2, true) ? json_encode($this->faker->randomElements(['Option A','Option B','Option C','Option D'], 2, true)) : null,
            'order' => $this->faker->numberBetween(1, 10),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
