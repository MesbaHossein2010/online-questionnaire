<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fmu;
use App\Models\Form;
use App\Models\Question;
use App\Models\Submission;
use App\Models\Answer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FmuSeeder extends Seeder
{
    public function run(): void
    {
        $meId = DB::table('fmus')->insertGetId([
            'name' => 'me',
            'email' => 'me@me.com',
            'password' => Hash::make('123456'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $me = Fmu::find($meId);

        // Each FMU has 2-5 forms
        Form::factory(rand(2, 5))->for($me)->create()->each(function ($form) {

            // Each Form has 3-7 questions
            Question::factory(rand(3, 7))->for($form)->create();

            // Each Form has 5-15 submissions (public users filling it)
            Submission::factory(rand(5, 15))->for($form)->create()->each(function ($submission) use ($form) {
                // For each submission, create an Answer for every question of this form
                foreach ($form->questions as $question) {
                    Answer::factory()->for($submission)->for($question)->create();
                }
            });

        });

        // Create 5 FMUs
        Fmu::factory(5)->create()->each(function ($fmu) {

            // Each FMU has 2-5 forms
            Form::factory(rand(2, 5))->for($fmu)->create()->each(function ($form) {

                // Each Form has 3-7 questions
                Question::factory(rand(3, 7))->for($form)->create();

                // Each Form has 5-15 submissions (public users filling it)
                Submission::factory(rand(5, 15))->for($form)->create()->each(function ($submission) use ($form) {
                    // For each submission, create an Answer for every question of this form
                    foreach ($form->questions as $question) {
                        Answer::factory()->for($submission)->for($question)->create();
                    }
                });

            });

        });
    }
}
