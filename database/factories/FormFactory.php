<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Form;
use App\Models\Fmu;
use Illuminate\Support\Str;

class FormFactory extends Factory
{
    protected $model = Form::class;

    public function definition()
    {
        $titles = [
            'پرسش‌نامه رضایت مشتری',
            'فرم بازخورد کارکنان',
            'ارزیابی کیفیت خدمات',
            'پرسش‌نامه تجربه محصول',
            'سنجش پاسخ پشتیبانی',
            'پرسش‌نامه تجربه ورود',
            'فرم بازخورد رویداد',
            'سنجش اثربخشی آموزش',
            'پرسش‌نامه کاربردپذیری وب',
            'فرم تجربه اپلیکیشن',
            'پرسش‌نامه خدمات ساختمان',
            'بازخورد درخواست نگهداری',
        ];

        return [
            'fmu_id' => Fmu::factory(),
            'title' => $this->faker->randomElement($titles),
            'description' => $this->faker->sentence(10),
            'max_time' => $this->faker->numberBetween(5, 60),
            'unique_link' => 'form-' . $this->faker->unique()->numberBetween(10000, 99999) . '-' . Str::lower(Str::random(8)),
            'is_active' => $this->faker->boolean(80),
        ];
    }

    public function inactive()
    {
        return $this->state(['is_active' => false]);
    }
}
