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
        $questionTexts = [
            'How would you rate our service?',
            'What is your age group?',
            'Do you recommend us to others?',
            'How often do you use our services?',
            'What can we improve?',
            'What is your email?',
            'Rate your overall experience',
            'When did you last visit us?',
            'What time slot works best for you?',
            'Which service do you use most?',
            'How did you hear about us?',
            'Priority: what matters most to you?',
            'What features would you like to see?',
            'How likely are you to return?',
            'Any additional feedback?',
            'How would you rate the response time?',
            'Which department did you contact?',
            'How satisfied are you with pricing?',
        ];

        $optionSets = [
            ['Very Satisfied', 'Satisfied', 'Neutral', 'Dissatisfied', 'Very Dissatisfied'],
            ['Under 18', '18-25', '26-35', '36-50', '51+'],
            ['Yes', 'No'],
            ['Daily', 'Weekly', 'Monthly', 'Rarely', 'Never'],
            ['Customer Support', 'Sales', 'IT', 'HR', 'Facilities'],
            ['Web', 'Social Media', 'Referral', 'Advertisement', 'Other'],
            ['Feature A', 'Feature B', 'Feature C', 'Feature D'],
            ['1', '2', '3', '4', '5'],
            ['Fast', 'Medium', 'Slow', 'Very Slow'],
            ['Highly Likely', 'Likely', 'Neutral', 'Unlikely', 'Very Unlikely'],
        ];

        $type = $this->faker->randomElement([
            'radio', 'checkbox', 'text', 'textarea', 'number',
            'star', 'select', 'date', 'time', 'email', 'priority_rearrange'
        ]);

        // Only choice-based types get options
        $choiceTypes = ['radio', 'checkbox', 'select', 'priority_rearrange'];
        $options = in_array($type, $choiceTypes)
            ? $this->faker->randomElement($optionSets)
            : null;

        return [
            'form_id' => Form::factory(),
            'type' => $type,
            'text' => $this->faker->randomElement($questionTexts),
            'options' => $options,
            'order' => $this->faker->numberBetween(1, 15),
            'is_required' => $this->faker->boolean(70),
        ];
    }

    public function textQuestion()
    {
        return $this->state([
            'type' => 'text',
            'options' => null,
        ]);
    }

    public function choiceQuestion()
    {
        return $this->state([
            'type' => 'radio',
            'options' => ['Option 1', 'Option 2', 'Option 3', 'Option 4'],
        ]);
    }

    public function starQuestion()
    {
        return $this->state([
            'type' => 'star',
            'options' => null,
        ]);
    }

    public function required()
    {
        return $this->state(['is_required' => true]);
    }
}
