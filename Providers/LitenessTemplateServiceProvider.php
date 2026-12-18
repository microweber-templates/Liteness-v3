<?php

namespace Templates\Liteness\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class LitenessTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Liteness';

    protected string $moduleNameLower = 'liteness';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
