<?php

namespace App\Providers;

use App\Models\Combate;
use App\Models\Competidor;
use App\Models\Pago;
use App\Models\Torneo;
use App\Policies\CombatePolicy;
use App\Policies\CompetidorPolicy;
use App\Policies\PagoPolicy;
use App\Policies\TorneoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Torneo::class => TorneoPolicy::class,
        Combate::class => CombatePolicy::class,
        Pago::class => PagoPolicy::class,
        Competidor::class => CompetidorPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
