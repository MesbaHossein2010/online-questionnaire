<?php

namespace App\Providers;

use App\Models\Form;
use App\Models\Question;
use App\Policies\AnalyticsPolicy;
use App\Policies\FormPolicy;
use App\Policies\QuestionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Form::class => FormPolicy::class,
        Question::class => QuestionPolicy::class,
        // Analytics uses Form model for authorization
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Analytics authorization gate
        \Illuminate\Support\Facades\Gate::define('view-analytics', function ($fmu, Form $form) {
            return (new AnalyticsPolicy())->view($fmu, $form);
        });

        \Illuminate\Support\Facades\Gate::define('export-analytics', function ($fmu, Form $form) {
            return (new AnalyticsPolicy())->export($fmu, $form);
        });
    }
}