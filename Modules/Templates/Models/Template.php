<?php

namespace Modules\Templates\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\IAM\Models\User;
use Modules\Marketplace\Models\TemplateListing;
use Modules\Templates\Models\TemplateCategory;
use Modules\Templates\Models\TemplateSubmission;
use Modules\Templates\Models\TemplateTag;
use Modules\Templates\Models\TemplateVersion;

class Template extends Model
{
    use SoftDeletes;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_user_id');
    }

    public function templateCategorys(): BelongsToMany
    {
        return $this->belongsToMany(TemplateCategory::class, 'template_category_template');
    }

    public function templateTags(): BelongsToMany
    {
        return $this->belongsToMany(TemplateTag::class, 'template_tag_template');
    }

    public function templateVersions(): HasMany
    {
        return $this->hasMany(TemplateVersion::class);
    }

    public function templateSubmissions(): HasMany
    {
        return $this->hasMany(TemplateSubmission::class);
    }

    public function templateListings(): HasMany
    {
        return $this->hasMany(TemplateListing::class);
    }
}
