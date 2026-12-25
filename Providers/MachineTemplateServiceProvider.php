<?php

namespace Templates\Machine\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class MachineTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Machine';

    protected string $moduleNameLower = 'machine';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
