<?php

namespace App\Policies;

use App\Models\Fmu;
use App\Models\Form;

class AnalyticsPolicy
{
    /**
     * Determine whether the user can view analytics index (list of forms).
     */
    public function viewAny(Fmu $fmu): bool
    {
        return true; // Authenticated users can see their own forms list
    }

    /**
     * Determine whether the user can view analytics for a specific form.
     */
    public function view(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }

    /**
     * Determine whether the user can export analytics data.
     */
    public function export(Fmu $fmu, Form $form): bool
    {
        return $fmu->id === $form->fmu_id;
    }
}