<?php

namespace Templates\Guesthouse\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class GuesthouseTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Guesthouse';

    protected string $moduleNameLower = 'guesthouse';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
