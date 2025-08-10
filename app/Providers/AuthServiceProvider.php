<?php
namespace App\Providers;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;


class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        $this->registerPolicies(); // required

        Gate::before(function (User $user, string $ability) {
            return method_exists($user, 'hasPermission') && $user->hasPermission($ability)
                ? true
                : null;
        });
    }
}
