<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\ClientDocument;
use App\Models\Note;
use App\Models\Project;
use App\Models\Task;
use App\Policies\ClientDocumentPolicy;
use App\Policies\ClientPolicy;
use App\Policies\NotePolicy;
use App\Policies\ProjectPolicy;
use App\Policies\TaskPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;

class AppServiceProvider extends AuthServiceProvider
{
    protected $policies = [
        Client::class         => ClientPolicy::class,
        Project::class        => ProjectPolicy::class,
        Task::class           => TaskPolicy::class,
        Note::class           => NotePolicy::class,
        ClientDocument::class => ClientDocumentPolicy::class,
    ];

    public function register(): void
    {
    }

    public function boot(): void
    {
        $this->registerPolicies();

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(120)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });
    }
}
