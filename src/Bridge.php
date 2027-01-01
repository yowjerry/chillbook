<?php

namespace Chillbook;

use Illuminate\Support\ServiceProvider;

class Bridge extends ServiceProvider{
    public function register()
    {
        $this->app->singleton(Chillbook::class);
    }

    public function boot(Chillbook $chillbook){
        $chillbook->boot();
    }
}