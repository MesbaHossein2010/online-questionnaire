<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Fmu;
use Illuminate\Support\Facades\Hash;

class FmuFactory extends Factory
{
    protected $model = Fmu::class;

    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'password' => Hash::make('123456'),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }
}
