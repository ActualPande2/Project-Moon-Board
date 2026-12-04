<?php

namespace App\Providers;

use App\Models\Reply;
use App\Models\Thread;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Model::preventLazyLoading(! app()->isProduction());

        Gate::define('manage-lookups', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-moderation', fn (User $user): bool => $user->canModerateContent());
        Gate::define(
            'manage-thread',
            fn (User $user, Thread $thread): bool => $user->isAdmin()
                || (int) $user->getKey() === (int) $thread->user_id,
        );
        Gate::define(
            'delete-thread',
            fn (User $user, Thread $thread): bool => $user->canModerateContent()
                || (int) $user->getKey() === (int) $thread->user_id,
        );
        Gate::define(
            'manage-reply',
            fn (User $user, Reply $reply): bool => $user->isAdmin()
                || (int) $user->getKey() === (int) $reply->user_id,
        );
        Gate::define(
            'delete-reply',
            fn (User $user, Reply $reply): bool => $user->canModerateContent()
                || (int) $user->getKey() === (int) $reply->user_id,
        );
    }
}
