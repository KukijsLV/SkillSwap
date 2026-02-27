<?php

namespace App\Providers;

use App\Models\Listing;
use App\Models\Message;
use App\Models\Text;
use App\Policies\ListingPolicy;
use App\Policies\MessagePolicy;
use App\Policies\TextPolicy;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        Listing::class => ListingPolicy::class,
        Message::class => MessagePolicy::class,
        Text::class => TextPolicy::class,
    ];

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
        //
    }
}

