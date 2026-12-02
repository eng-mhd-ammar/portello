<?php

namespace Modules\Marketplace\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Marketplace\Models\TemplatePurchase;
use Modules\Templates\Models\TemplateVersion;

class TemplateLicense extends WorkspaceOwnedModel
{

    public function templatePurchase(): BelongsTo
    {
        return $this->belongsTo(TemplatePurchase::class, 'template_purchase_id');
    }

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class, 'template_version_id');
    }
}
