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
            'submitted_at' => $this->faker->dateTimeBetween('-60 days', 'now'),
            'ip' => $this->faker->ipv4(),
            'user_agent' => $this->faker->userAgent(),
            'referer' => $this->faker->optional()->url(),
            'meta' => null,
            'completed' => $this->faker->randomElement(['yes', 'no']),
            'progress' => 0,
        ];
    }

    public function completed()
    {
        return $this->state(['completed' => 'yes']);
    }

    public function incomplete()
    {
        return $this->state(['completed' => 'no']);
    }
}