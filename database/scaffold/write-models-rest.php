<?php

declare(strict_types=1);

/** @var callable $writeModel */
/** @var string $root */
$defs = [
    ['Plans', 'Plan', '<?php

namespace Modules\Plans\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Billing\Models\Subscription;

class Plan extends Model
{
    use SoftDeletes;

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(Feature::class, \'plan_features\')
            ->withPivot(\'is_enabled\');
    }

    public function limits(): HasMany
    {
        return $this->hasMany(PlanLimit::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }
}
'],
    ['Plans', 'Feature', '<?php

namespace Modules\Plans\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Feature extends Model
{
    public function plans(): BelongsToMany
    {
        return $this->belongsToMany(Plan::class, \'plan_features\')
            ->withPivot(\'is_enabled\');
    }
}
'],
    ['Plans', 'PlanLimit', '<?php

namespace Modules\Plans\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlanLimit extends Model
{
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }
}
'],
];

foreach ($defs as [$module, $class, $body]) {
    $writeModel($root, $module, $class, $body."\n");
}
