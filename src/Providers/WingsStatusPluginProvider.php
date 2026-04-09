<?php

namespace AirplaneGobrr\WingsStatus\Providers;

use Illuminate\Support\ServiceProvider;

class WingsStatusPluginProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->mergeConfigFrom(plugin_path('wings-status', 'config/wings-status.php'), 'wings-status');
    }
}
