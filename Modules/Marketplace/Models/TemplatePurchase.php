<?php

namespace Modules\Marketplace\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Creator\Models\CreatorTransaction;
use Modules\IAM\Models\User;
use Modules\Marketplace\Models\TemplateLicense;
use Modules\Marketplace\Models\TemplateListing;

class TemplatePurchase extends WorkspaceOwnedModel
{

    public function templateListing(): BelongsTo
    {
        return $this->belongsTo(TemplateListing::class, 'template_listing_id');
    }

    public function purchasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'purchased_by_user_id');
    }

    public function templateLicenses(): HasMany
    {
        return $this->hasMany(TemplateLicense::class);
    }

    public function creatorTransactions(): HasMany
    {
        return $this->hasMany(CreatorTransaction::class);
    }
}
