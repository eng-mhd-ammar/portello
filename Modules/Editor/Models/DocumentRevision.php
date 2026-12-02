<?php

namespace Modules\Editor\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Editor\Models\PortfolioDocument;
use Modules\IAM\Models\User;

class DocumentRevision extends WorkspaceOwnedModel
{

    public function portfolioDocument(): BelongsTo
    {
        return $this->belongsTo(PortfolioDocument::class, 'portfolio_document_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
