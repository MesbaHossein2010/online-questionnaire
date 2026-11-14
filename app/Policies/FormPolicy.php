<?php

namespace App\Policies;

use App\Models\Form;
use App\Models\Fmu;

class FormPolicy
{
    /**
     * Determine whether the user can view any forms.
     */
    public function viewAny(Fmu $fmu): bool
    {
        return true; // Authenticated users can list their own forms
    }

    /**
     * Determine whether the user can view the form.
     */
    public function view(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }

    /**
     * Determine whether the user can create forms.
     */
    public function create(Fmu $fmu): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the form.
     */
    public function update(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }

    /**
     * Determine whether the user can delete the form.
     */
    public function delete(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }

    /**
     * Determine whether the user can restore the form.
     */
    public function restore(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }

    /**
     * Determine whether the user can permanently delete the form.
     */
    public function forceDelete(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }
}