<?php

namespace App\Providers;

use App\Models\User;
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
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('isTAUser', fn(User $user) => $user->isCoordinatorTA() || $user->isStudent() || $user->isLecturer());

        Gate::define('isCoordinatorTA', fn(User $user) => $user->isCoordinatorTA() || $user->isAdmin());

        Gate::define('isCoordinatorPKL', fn(User $user) => $user->isCoordinatorPKL() || $user->isAdmin());

        Gate::define('isAdminPKL', fn(User $user) => $user->isCoordinatorPKL() || $user->isAdmin() || $user->isLecturer());

        Gate::define('isStudent', fn(User $user) => $user->isStudent());

        Gate::define('isLecturer', fn(User $user) => $user->isLecturer());

        Gate::define('isAdmin', fn(User $user) => $user->isAdmin());

        Gate::define('isAdminTA', fn(User $user) => $user->isAdmin() || $user->isCoordinatorTA() || $user->isLecturer());

        Gate::define('isAccessible', function (User $user, ...$roleNames) {
            foreach ($roleNames as $roleName) if ($user->hasRole($roleName)) return true;

            return false;
        });
    }
}
