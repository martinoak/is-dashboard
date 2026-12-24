<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserHasRole;
use App\Http\Middleware\RequireTwoFactorForAgency;
use App\Models\IntendedParent;
use App\Models\Journey;
use App\Models\Surrogate;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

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
        Model::preventLazyLoading(! $this->app->isProduction());

        Relation::enforceMorphMap([
            'surrogate' => Surrogate::class,
            'intended_parent' => IntendedParent::class,
            'journey' => Journey::class,
        ]);

        Livewire::addPersistentMiddleware([
            EnsureUserHasRole::class,
            EnsureEmailIsVerified::class,
            RequireTwoFactorForAgency::class,
        ]);
    }
}
