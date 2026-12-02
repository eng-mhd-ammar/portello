<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Admin\Providers\AdminServiceProvider;
use Modules\Analytics\Providers\AnalyticsServiceProvider;
use Modules\Audit\Providers\AuditServiceProvider;
use Modules\Billing\Providers\BillingServiceProvider;
use Modules\Core\Providers\CoreServiceProvider;
use Modules\Creator\Providers\CreatorServiceProvider;
use Modules\Deployment\Providers\DeploymentServiceProvider;
use Modules\Domains\Providers\DomainsServiceProvider;
use Modules\Editor\Providers\EditorServiceProvider;
use Modules\IAM\Providers\IAMServiceProvider;
use Modules\Marketplace\Providers\MarketplaceServiceProvider;
use Modules\Moderation\Providers\ModerationServiceProvider;
use Modules\Notifications\Providers\NotificationsServiceProvider;
use Modules\Plans\Providers\PlansServiceProvider;
use Modules\Portfolio\Providers\PortfolioServiceProvider;
use Modules\Rendering\Providers\RenderingServiceProvider;
use Modules\Storage\Providers\StorageServiceProvider;
use Modules\Support\Providers\SupportServiceProvider;
use Modules\Templates\Providers\TemplatesServiceProvider;
use Modules\Workspaces\Providers\WorkspacesServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->register(CoreServiceProvider::class);
        $this->app->register(IAMServiceProvider::class);
        $this->app->register(WorkspacesServiceProvider::class);
        $this->app->register(PlansServiceProvider::class);
        $this->app->register(BillingServiceProvider::class);
        $this->app->register(TemplatesServiceProvider::class);
        $this->app->register(MarketplaceServiceProvider::class);
        $this->app->register(CreatorServiceProvider::class);
        $this->app->register(PortfolioServiceProvider::class);
        $this->app->register(EditorServiceProvider::class);
        $this->app->register(DeploymentServiceProvider::class);
        $this->app->register(RenderingServiceProvider::class);
        $this->app->register(DomainsServiceProvider::class);
        $this->app->register(StorageServiceProvider::class);
        $this->app->register(AnalyticsServiceProvider::class);
        $this->app->register(NotificationsServiceProvider::class);
        $this->app->register(ModerationServiceProvider::class);
        $this->app->register(SupportServiceProvider::class);
        $this->app->register(AuditServiceProvider::class);
        $this->app->register(AdminServiceProvider::class);
    }

    public function boot(): void
    {
        //
    }
}
