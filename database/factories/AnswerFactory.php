<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Answer;
use App\Models\Question;
use App\Models\Submission;

class AnswerFactory extends Factory
{
    protected $model = Answer::class;

    public function definition()
    {
        return [
            'submission_id' => Submission::factory(),
            'question_id' => Question::factory(),
            'answer_value' => $this->faker->randomElement([
                $this->faker->sentence,
                $this->faker->numberBetween(1,5),
                json_encode($this->faker->randomElements(['Option A','Option B','Option C'], 2, true))
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
