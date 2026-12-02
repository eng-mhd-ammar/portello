<?php

namespace Modules\Marketplace\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\IAM\Models\User;
use Modules\Marketplace\Models\TemplateListing;

class TemplateReview extends Model
{
    use SoftDeletes;

    public function templateListing(): BelongsTo
    {
        return $this->belongsTo(TemplateListing::class, 'template_listing_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
