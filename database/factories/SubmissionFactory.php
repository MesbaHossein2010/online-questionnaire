<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Submission;
use App\Models\Form;

class SubmissionFactory extends Factory
{
    protected $model = Submission::class;

    public function definition()
    {
        return [
            'form_id' => Form::factory(),
            'submitted_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'ip' => $this->faker->ipv4,
            'user_agent' => $this->faker->userAgent,
            'completed' => $this->faker->randomElement(['yes','no']),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
