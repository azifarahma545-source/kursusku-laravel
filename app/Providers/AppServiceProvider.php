<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use App\Observers\AuditLogObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Course::observe(AuditLogObserver::class);
        Participant::observe(AuditLogObserver::class);
        Enrollment::observe(AuditLogObserver::class);
    }
}