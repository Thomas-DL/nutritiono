<?php

namespace App\Providers;

use App\Admin\Settings;
use App\Blocks\Recipe\RecipeBlocks;
use App\Blocks\Disclaimer;
use App\Blocks\Sommaire;
use App\Support\RecipeFilter;
use Roots\Acorn\Sage\SageServiceProvider;

class ThemeServiceProvider extends SageServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        parent::register();

        $this->app->singleton(Settings::class);
        $this->app->singleton(Disclaimer::class);
        $this->app->singleton(Sommaire::class);
        $this->app->singleton(RecipeBlocks::class);
        $this->app->singleton(RecipeFilter::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        $this->app->make(Settings::class);
        $this->app->make(Disclaimer::class);
        $this->app->make(Sommaire::class);
        $this->app->make(RecipeBlocks::class);
        $this->app->make(RecipeFilter::class);
    }
}
