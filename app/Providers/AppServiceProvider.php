<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Policies\ClientPolicy;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       Gate::policy(Client::class,ClientPolicy::class);
        Relation::MorphMap(
            [
                'posts' => Client::class,
                'users' => User::class,
                'parks' => Project::class,
                'zoos' => Task::class,
            ]
        );
    }
}
