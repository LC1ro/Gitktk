<?php

namespace App\Providers;

use App\Models\Attachment;
use App\Models\Contest;
use App\Models\Submission;
use App\Policies\AttachmentPolicy;
use App\Policies\ContestPolicy;
use App\Policies\SubmissionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Регистрируем политики
        Gate::policy(Contest::class,    ContestPolicy::class);
        Gate::policy(Submission::class, SubmissionPolicy::class);
        Gate::policy(Attachment::class, AttachmentPolicy::class);

        // Даём администратору полный доступ
        Gate::before(function ($user, $ability) {
            if ($user->isAdmin()) {
                return true;
            }
        });
    }
}
