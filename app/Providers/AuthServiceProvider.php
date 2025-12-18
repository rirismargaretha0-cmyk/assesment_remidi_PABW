<?php

namespace App\Providers;

use App\Models\Lamaran;
use App\Policies\LamaranPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Lamaran::class => LamaranPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
