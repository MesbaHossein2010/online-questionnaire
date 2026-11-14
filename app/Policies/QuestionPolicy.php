<?php

namespace App\Policies;

use App\Models\Fmu;
use App\Models\Question;
use App\Models\Form;

class QuestionPolicy
{
    /**
     * Determine whether the user can view any questions.
     */
    public function viewAny(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }

    /**
     * Determine whether the user can view the question.
     */
    public function view(Fmu $fmu, Question $question): bool
    {
        return $fmu->id === $question->form->fmu_id;
    }

    /**
     * Determine whether the user can create questions.
     */
    public function create(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }

    /**
     * Determine whether the user can update the question.
     */
    public function update(Fmu $fmu, Question $question): bool
    {
        return $fmu->id === $question->form->fmu_id;
    }

    /**
     * Determine whether the user can delete the question.
     */
    public function delete(Fmu $fmu, Question $question): bool
    {
        return $fmu->id === $question->form->fmu_id;
    }
}