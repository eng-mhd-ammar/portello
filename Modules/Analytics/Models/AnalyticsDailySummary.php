<?php

namespace Modules\Analytics\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Portfolio\Models\Portfolio;

class AnalyticsDailySummary extends WorkspaceOwnedModel
{

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }
}
