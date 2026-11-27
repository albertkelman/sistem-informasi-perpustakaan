<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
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
        Paginator::useTailwind();

        // Hanya admin yang boleh kelola user
        Gate::define('manage-users', fn (User $user) => $user->isAdmin());

        // Hanya admin yang boleh tambah, edit, hapus kategori
        Gate::define('manage-categories', fn (User $user) => $user->isAdmin());
    }
}