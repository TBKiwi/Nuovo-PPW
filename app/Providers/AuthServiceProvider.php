<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\{User, Project};

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('delete-project', function (User $user, Project $project) {
            return in_array($user->role, ['admin','pi'], true);
        });
    }
}
