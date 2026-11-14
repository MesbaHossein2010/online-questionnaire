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
        $valueType = $this->faker->randomElement(['string', 'number', 'array']);

        $answerValue = match($valueType) {
            'string' => $this->faker->randomElement([
                'سودا من',
                'بسیار راضی بودم',
                'باید بهبود یابد',
                'ممنون از خدمات خوب شما',
                $this->faker->sentence(),
            ]),
            'number' => $this->faker->numberBetween(1, 5),
            'array' => $this->faker->randomElements(
                ['گزینه ۱', 'گزینه ۲', 'گزینه ۳', 'گزینه ۴'],
                $this->faker->numberBetween(1, 3),
                true
            ),
        };

        return [
            'submission_id' => Submission::factory(),
            'question_id' => Question::factory(),
            'answer_value' => $answerValue,
        ];
    }

    public function textAnswer()
    {
        return $this->state([
            'answer_value' => fn() => $this->faker->randomElement([
                'جواب متنی خوب',
                'بسیار عالی بود',
                'نیاز به بهبود دارد',
                $this->faker->sentence(),
            ]),
        ]);
    }

    public function numberAnswer()
    {
        return $this->state([
            'answer_value' => fn() => $this->faker->numberBetween(1, 5),
        ]);
    }

    public function arrayAnswer()
    {
        return $this->state([
            'answer_value' => fn() => $this->faker->randomElements(
                ['گزینه ۱', 'گزینه ۲', 'گزینه ۳'],
                $this->faker->numberBetween(1, 2),
                true
            ),
        ]);
    }
}