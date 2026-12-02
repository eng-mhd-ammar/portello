<?php

namespace Modules\Templates\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Modules\Templates\Models\Template;

class TemplateCategory extends Model
{

    public function templates(): BelongsToMany
    {
        return $this->belongsToMany(Template::class, 'template_category_template');
    }
}
