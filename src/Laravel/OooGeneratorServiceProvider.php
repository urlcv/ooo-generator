<?php

declare(strict_types=1);

namespace URLCV\OooGenerator\Laravel;

use Illuminate\Support\ServiceProvider;

class OooGeneratorServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'ooo-generator');
    }
}
