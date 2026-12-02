<?php

namespace Modules\Portfolio\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Editor\Models\PortfolioDocument;
use Modules\Portfolio\Models\Portfolio;

class PortfolioPage extends WorkspaceOwnedModel
{
    use SoftDeletes;

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }

    public function portfolioDocuments(): HasMany
    {
        return $this->hasMany(PortfolioDocument::class);
    }
}
