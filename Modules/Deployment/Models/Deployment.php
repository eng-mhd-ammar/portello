<?php

namespace Modules\Deployment\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Deployment\Models\DeploymentArtifact;
use Modules\Deployment\Models\DeploymentLog;
use Modules\Deployment\Models\DeploymentRollback;
use Modules\Editor\Models\DocumentRevision;
use Modules\Portfolio\Models\Portfolio;
use Modules\Templates\Models\TemplateVersion;

class Deployment extends WorkspaceOwnedModel
{

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class, 'template_version_id');
    }

    public function documentRevision(): BelongsTo
    {
        return $this->belongsTo(DocumentRevision::class, 'document_revision_id');
    }

    public function deploymentArtifacts(): HasMany
    {
        return $this->hasMany(DeploymentArtifact::class);
    }

    public function deploymentLogs(): HasMany
    {
        return $this->hasMany(DeploymentLog::class);
    }

    public function deploymentRollbacks(): HasMany
    {
        return $this->hasMany(DeploymentRollback::class);
    }
}
