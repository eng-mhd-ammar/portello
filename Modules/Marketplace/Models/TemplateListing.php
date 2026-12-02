<?php

namespace Modules\Marketplace\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\IAM\Models\User;
use Modules\Marketplace\Models\TemplatePurchase;
use Modules\Marketplace\Models\TemplateRating;
use Modules\Marketplace\Models\TemplateReview;
use Modules\Templates\Models\Template;
use Modules\Templates\Models\TemplateVersion;

class TemplateListing extends Model
{
    use SoftDeletes;

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'template_id');
    }

    public function templateVersion(): BelongsTo
    {
        return $this->belongsTo(TemplateVersion::class, 'template_version_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function templatePurchases(): HasMany
    {
        return $this->hasMany(TemplatePurchase::class);
    }

    public function templateReviews(): HasMany
    {
        return $this->hasMany(TemplateReview::class);
    }

    public function templateRatings(): HasMany
    {
        return $this->hasMany(TemplateRating::class);
    }
}
