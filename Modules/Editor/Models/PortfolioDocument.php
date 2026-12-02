<?php

namespace Modules\Editor\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Editor\Models\DocumentRevision;
use Modules\Portfolio\Models\PortfolioPage;

class PortfolioDocument extends WorkspaceOwnedModel
{

    public function portfolioPage(): BelongsTo
    {
        return $this->belongsTo(PortfolioPage::class, 'portfolio_page_id');
    }

    public function documentRevisions(): HasMany
    {
        return $this->hasMany(DocumentRevision::class);
    }
}
