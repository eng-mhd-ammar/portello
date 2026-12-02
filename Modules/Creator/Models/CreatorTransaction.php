<?php

namespace Modules\Creator\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Modules\Creator\Models\CreatorProfile;
use Modules\Marketplace\Models\TemplatePurchase;

class CreatorTransaction extends Model
{

    public function creatorProfile(): BelongsTo
    {
        return $this->belongsTo(CreatorProfile::class, 'creator_profile_id');
    }

    public function templatePurchase(): BelongsTo
    {
        return $this->belongsTo(TemplatePurchase::class, 'template_purchase_id');
    }
}
