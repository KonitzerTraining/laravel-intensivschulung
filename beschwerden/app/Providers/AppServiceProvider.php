<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

// Service Provider: hier wird die Anwendung beim Start eingerichtet
// → Handbuch 9.2 „Service-Klassen und Dependency Injection“
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Seitenumschalter im Bootstrap-5-Stil statt Tailwind
        // → Handbuch 13.2 „Paginierung“
        Paginator::useBootstrapFive();

        // Gate: Berechtigung, die zu keinem Modell gehört
        // → Handbuch 16.3 „Rollen, Policies und Gates“
        Gate::define('exportieren', fn (User $user): bool => $user->istLeitung());
    }
}
