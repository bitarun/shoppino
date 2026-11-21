<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use App\Models\Permission;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        Gate::define('edit-comment', function ($user, $commentUser) {
            return $user->id == $commentUser->id;
        });

        Gate::before(function ($user) {
            if ($user->is_superuser) {
                return true;
            }
        });

        // the permissions table may not exist yet (fresh install / before migrate)
        try {
            $names = Permission::query()->pluck('name');
        } catch (\Throwable $e) {
            return;
        }

        foreach ($names as $name) {
            $needsTarget = str_starts_with($name, 'details-') || str_starts_with($name, 'review-') || str_starts_with($name, 'gallery-') || str_starts_with($name, 'edit-');

            if ($needsTarget) {
                // these also pass when the user acts on his own record
                Gate::define($name, function ($user, $thisUser) use ($name) {
                    return in_array($name, $user->permissionNames(), true) || $thisUser->id == $user->id;
                });
            } else {
                Gate::define($name, function ($user) use ($name) {
                    return in_array($name, $user->permissionNames(), true);
                });
            }
        }
    }
}
