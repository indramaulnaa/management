<?php

namespace App\Providers;

use App\Models\Event;
use App\Policies\EventPolicy;
use App\Models\TicketType; 
use App\Policies\TicketTypePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Event::class => EventPolicy::class,
        TicketType::class => TicketTypePolicy::class,
    ];

    public function boot()
    {
        //
    }
}
