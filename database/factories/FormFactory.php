<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Form;
use App\Models\Fmu;

class FormFactory extends Factory
{
    protected $model = Form::class;

    public function definition()
    {
        return [
            'fmu_id' => Fmu::factory(),
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'max_time' => $this->faker->numberBetween(1, 120), // in minutes
            'unique_link' => $this->faker->unique()->slug,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
