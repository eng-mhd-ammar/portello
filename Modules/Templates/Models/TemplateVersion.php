<?php

namespace Modules\Templates\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Modules\Templates\Models\Template;
use Modules\Templates\Models\TemplateAsset;
use Modules\Templates\Models\TemplateSubmission;

class TemplateVersion extends Model
{

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'template_id');
    }

    public function templateAssets(): HasMany
    {
        return $this->hasMany(TemplateAsset::class);
    }

    public function templateSubmissions(): HasMany
    {
        return $this->hasMany(TemplateSubmission::class);
    }
}
