<?php

namespace Modules\Portfolio\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Deployment\Models\Deployment;
use Modules\Domains\Models\Domain;
use Modules\Storage\Models\Media;
use Modules\Templates\Models\TemplateVersion;

class Portfolio extends WorkspaceOwnedModel
{
    use SoftDeletes;

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class, 'template_version_id');
    }

    public function portfolioPages(): HasMany
    {
        return $this->hasMany(PortfolioPage::class);
    }

    public function portfolioSettings(): HasMany
    {
        return $this->hasMany(PortfolioSetting::class);
    }

    public function portfolioPublications(): HasMany
    {
        return $this->hasMany(PortfolioPublication::class);
    }

    public function domains(): HasMany
    {
        return $this->hasMany(Domain::class);
    }

    public function deployments(): HasMany
    {
        return $this->hasMany(Deployment::class);
    }

    public function media(): HasMany
    {
        return $this->hasMany(Media::class);
    }
}
