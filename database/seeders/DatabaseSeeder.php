<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Fmu;
use App\Models\Form;
use App\Models\Question;
use App\Models\Submission;
use App\Models\Answer;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create FMU accounts
        $this->seedFmus();

        // 2. Create forms for each FMU
        $this->seedForms();

        // 3. Create questions for each form
        $this->seedQuestions();

        // 4. Create submissions with answers
        $this->seedSubmissions();

        $this->command->info('All seed data created successfully.');
    }

    private function seedFmus(): void
    {
        // The user's own account
        Fmu::firstOrCreate(
            ['email' => 'me@me.com'],
            [
                'name' => 'Mesba Hossein',
                'password' => Hash::make('123456'),
            ]
        );

        // 5 more FMU accounts
        $fmuNames = [
            'Hoyt McGlynn',
            'Zayna Al-Rashid',
            'Omid Farhadpour',
            'Sara Mousavi',
            'Reza Karimi',
        ];
        $fmuEmails = [
            'hoyt.mcglynn@example.com',
            'zayna.rashid@example.com',
            'omid.farhadpour@example.com',
            'sara.mousavi@example.com',
            'reza.karimi@example.com',
        ];

        foreach (array_keys($fmuNames) as $i) {
            Fmu::firstOrCreate(
                ['email' => $fmuEmails[$i]],
                [
                    'name' => $fmuNames[$i],
                    'password' => Hash::make('123456'),
                ]
            );
        }

        $this->command->info('FMU accounts created: 6 total');
    }

    private function seedForms(): void
    {
        $formTemplates = [
            [
                'title' => 'پرسش‌نامه رضایت مشتری',
                'description' => 'لطفاً این فرم را برای بهبود خدمات ما تکمیل کنید.',
                'questions' => [
                    ['type' => 'radio', 'text' => 'چقدر از خدمات ما راضی هستید؟', 'options' => ['بسیار راضی', 'راضی', 'متوسط', 'ناراضی', 'بسیار ناراضی'], 'is_required' => true],
                    ['type' => 'text', 'text' => 'نام و نام خانوادگی شما چیست؟', 'is_required' => true],
                    ['type' => 'email', 'text' => 'ایمیل خود را وارد کنید', 'is_required' => true],
                    ['type' => 'star', 'text' => 'به خدمات ما چند ستاره می‌دهید؟', 'is_required' => true],
                    ['type' => 'textarea', 'text' => 'آیا نکته یا پیشنهادی برای بهبود دارید؟', 'is_required' => false],
                    ['type' => 'checkbox', 'text' => 'کدام خدمات را استفاده کرده‌اید؟', 'options' => ['پشتیبانی', 'فروش', 'IT', 'انسانی', 'تجهیزات'], 'is_required' => true],
                    ['type' => 'select', 'text' => 'از چه کانالی با ما آشنا شدید؟', 'options' => ['وبسایت', 'شبکه‌های اجتماعی', 'معرفی دوستان', 'آگهی', 'سایر'], 'is_required' => false],
                    ['type' => 'date', 'text' => 'آخرین بازدید شما چه زمانی بود؟', 'is_required' => false],
                    ['type' => 'time', 'text' => 'کدام بازه زمانی برایتان مناسب‌تر است؟', 'is_required' => false],
                    ['type' => 'number', 'text' => 'چند سال است مشتری ما هستید؟', 'is_required' => false],
                ],
            ],
            [
                'title' => 'فرم بازخورد کارکنان',
                'description' => 'دیدگاه شما درباره محیط کار و خدمات داخلی',
                'questions' => [
                    ['type' => 'radio', 'text' => 'از محیط کار فعلی چقدر راضی هستید؟', 'options' => ['بسیار راضی', 'راضی', 'متوسط', 'ناراضی', 'بسیار ناراضی'], 'is_required' => true],
                    ['type' => 'text', 'text' => 'نام کامل خود را وارد کنید', 'is_required' => true],
                    ['type' => 'star', 'text' => 'به فضای کاری چند ستاره می‌دهید؟', 'is_required' => true],
                    ['type' => 'checkbox', 'text' => 'کدام امکانات را نیاز دارید؟', 'options' => ['مکان کار بهتر', 'دوره آموزشی', 'مزایای بیشتر', 'انعطاف زمانی', 'سایر'], 'is_required' => false],
                    ['type' => 'textarea', 'text' => 'پیشنهاد شما برای بهبود محیط کار چیست؟', 'is_required' => false],
                ],
            ],
            [
                'title' => 'ارزیابی کیفیت خدمات',
                'description' => 'امتیاز دهید تا بتوانیم بهتر شویم',
                'questions' => [
                    ['type' => 'radio', 'text' => 'سرعت پاسخ‌گویی ما را چگونه ارزیابی می‌کنید؟', 'options' => ['بسیار سریع', 'سریع', 'متوسط', 'آهسته', 'بسیار آهسته'], 'is_required' => true],
                    ['type' => 'star', 'text' => 'به کیفیت پاسخ‌ها چند ستاره می‌دهید؟', 'is_required' => true],
                    ['type' => 'select', 'text' => 'کدام بخش را تماس داشتید؟', 'options' => ['پشتیبانی', 'فروش', 'IT', 'انسانی', 'تجهیزات'], 'is_required' => true],
                    ['type' => 'text', 'text' => 'موضوع درخواست شما چه بود؟', 'is_required' => false],
                    ['type' => 'textarea', 'text' => 'تجربه کامل خود را بنویسید', 'is_required' => false],
                    ['type' => 'date', 'text' => 'تاریخ درخواست شما چه بود؟', 'is_required' => true],
                ],
            ],
            [
                'title' => 'فرم نظرسنجی محصول',
                'description' => 'درباره محصول جدید ما نظر بدهید',
                'questions' => [
                    ['type' => 'radio', 'text' => 'آیا محصول را به دیگران توصیه می‌کنید؟', 'options' => ['بله', 'خیر'], 'is_required' => true],
                    ['type' => 'star', 'text' => 'به محصول چند ستاره می‌دهید؟', 'is_required' => true],
                    ['type' => 'text', 'text' => 'مهم‌ترین ویژگی برای شما چیست؟', 'is_required' => true],
                    ['type' => 'checkbox', 'text' => 'کدام ویژگی‌ها برایتان مهم است؟', 'options' => ['قیمت', 'کیفیت', 'طراحی', 'پشتیبانی', 'سرعت'], 'is_required' => true],
                    ['type' => 'textarea', 'text' => 'پیشنهاد شما برای بهبود محصول چیست؟', 'is_required' => false],
                    ['type' => 'email', 'text' => 'ایمیل برای دریافت خبر', 'is_required' => false],
                ],
            ],
            [
                'title' => 'بررسی تجربه کاربری وب‌سایت',
                'description' => 'دیدگاه شما درباره طراحی و استفاده از وب‌سایت',
                'questions' => [
                    ['type' => 'radio', 'text' => 'کار با وب‌سایت برای شما چقدر آسان بود؟', 'options' => ['بسیار آسان', 'آسان', 'متوسط', 'سخت', 'بسیار سخت'], 'is_required' => true],
                    ['type' => 'star', 'text' => 'به طراحی کلی چند ستاره می‌دهید؟', 'is_required' => true],
                    ['type' => 'select', 'text' => 'از چه دستگاهی استفاده کردید؟', 'options' => ['موبایل', 'تبلت', 'لپ‌تاپ', 'دسکتاپ'], 'is_required' => true],
                    ['type' => 'text', 'text' => 'کدام بخش وب‌سایت مشکل داشت؟', 'is_required' => false],
                    ['type' => 'textarea', 'text' => 'نظرات خود را بنویسید', 'is_required' => false],
                ],
            ],
        ];

        $fmuIds = Fmu::pluck('id');

        foreach ($fmuIds as $fmuId) {
            foreach ($formTemplates as $index => $template) {
                Form::create([
                    'fmu_id' => $fmuId,
                    'title' => $template['title'],
                    'description' => $template['description'],
                    'max_time' => 30,
                    'unique_link' => 'form-' . strtolower($fmuId) . '-' . ($index + 1) . '-' . Str::lower(Str::random(8)),
                    'is_active' => true,
                ]);
            }
        }

        $this->command->info('Forms created: ' . Form::count() . ' total');
    }

    private function seedQuestions(): void
    {
        $questionTemplates = [
            [
                'type' => 'radio', 'text' => 'چقدر از خدمات ما راضی هستید؟',
                'options' => ['بسیار راضی', 'راضی', 'متوسط', 'ناراضی', 'بسیار ناراضی'], 'is_required' => true,
            ],
            [
                'type' => 'text', 'text' => 'نام و نام خانوادگی شما چیست؟', 'is_required' => true,
            ],
            [
                'type' => 'email', 'text' => 'ایمیل خود را وارد کنید', 'is_required' => true,
            ],
            [
                'type' => 'star', 'text' => 'به خدمات ما چند ستاره می‌دهید؟', 'is_required' => true,
            ],
            [
                'type' => 'textarea', 'text' => 'آیا نکته یا پیشنهادی برای بهبود دارید؟', 'is_required' => false,
            ],
            [
                'type' => 'checkbox', 'text' => 'کدام خدمات را استفاده کرده‌اید؟',
                'options' => ['پشتیبانی', 'فروش', 'IT', 'انسانی', 'تجهیزات'], 'is_required' => true,
            ],
            [
                'type' => 'select', 'text' => 'از چه کانالی با ما آشنا شدید؟',
                'options' => ['وبسایت', 'شبکه‌های اجتماعی', 'معرفی دوستان', 'آگهی', 'سایر'], 'is_required' => false,
            ],
            [
                'type' => 'date', 'text' => 'آخرین بازدید شما چه زمانی بود؟', 'is_required' => false,
            ],
            [
                'type' => 'time', 'text' => 'کدام بازه زمانی برایتان مناسب‌تر است؟', 'is_required' => false,
            ],
            [
                'type' => 'number', 'text' => 'چند سال است مشتری ما هستید؟', 'is_required' => false,
            ],
            [
                'type' => 'priority_rearrange', 'text' => 'مهم‌ترین ویژگی‌ها را مرتب کنید',
                'options' => ['قیمت', 'کیفیت', 'سرعت', 'پشتیبانی'], 'is_required' => false,
            ],
        ];

        $forms = Form::all();

        foreach ($forms as $form) {
            $questionCount = rand(4, min(8, count($questionTemplates)));
            $allKeys = array_keys($questionTemplates);
            shuffle($allKeys);
            $selected = array_slice($allKeys, 0, $questionCount);
            sort($selected);

            foreach ($selected as $i => $idx) {
                $q = $questionTemplates[$idx];
                $q['form_id'] = $form->id;
                $q['order'] = $i + 1;
                $q['options'] = $q['options'] ?? null;
                Question::create($q);
            }
        }

        $this->command->info('Questions created: ' . Question::count() . ' total');
    }

    private function seedSubmissions(): void
    {
        $answerPool = [
            'string' => ['سودا من', 'بسیار راضی بودم', 'باید بهبود یابد', 'ممنون از خدمات خوب شما', 'عالی بود'],
            'number' => [1, 2, 3, 4, 5],
            'array' => [
                ['بسیار راضی'],
                ['راضی', 'متوسط'],
                ['پشتیبانی', 'فروش'],
                ['قیمت', 'کیفیت'],
                ['وبسایت'],
                ['موبایل', 'لپ‌تاپ'],
            ],
        ];

        $forms = Form::all();

        foreach ($forms as $form) {
            $questions = $form->questions()->get();
            $subCount = rand(5, 15);

            for ($i = 0; $i < $subCount; $i++) {
                $submission = Submission::create([
                    'form_id' => $form->id,
                    'submitted_at' => now()->subDays(rand(0, 60)),
                    'ip' => fake()->ipv4(),
                    'user_agent' => fake()->userAgent(),
                    'referer' => fake()->optional()->url(),
                    'meta' => null,
                    'completed' => fake()->randomElement(['yes', 'yes', 'yes', 'no']),
                ]);

                foreach ($questions as $question) {
                    // Match answer type to question type
                    $value = match(true) {
                        in_array($question->type, ['radio', 'select', 'star', 'date', 'time', 'number'])
                            => fake()->randomElement($answerPool['number']),
                        in_array($question->type, ['checkbox', 'priority_rearrange'])
                            => fake()->randomElement($answerPool['array']),
                        default => fake()->randomElement($answerPool['string']),
                    };

                    Answer::create([
                        'submission_id' => $submission->id,
                        'question_id' => $question->id,
                        'answer_value' => $value,
                    ]);
                }
            }
        }

        $this->command->info('Submissions created: ' . Submission::count() . ' total');
        $this->command->info('Answers created: ' . Answer::count() . ' total');
    }
}