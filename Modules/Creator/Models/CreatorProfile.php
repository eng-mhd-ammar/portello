<?php

namespace Modules\Creator\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Model;
use Modules\Creator\Models\CreatorEarning;
use Modules\Creator\Models\CreatorPayout;
use Modules\Creator\Models\CreatorTransaction;
use Modules\IAM\Models\User;

class CreatorProfile extends Model
{

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creatorTransactions(): HasMany
    {
        return $this->hasMany(CreatorTransaction::class);
    }

    public function creatorPayouts(): HasMany
    {
        return $this->hasMany(CreatorPayout::class);
    }

    public function creatorEarning(): HasOne
    {
        return $this->hasOne(CreatorEarning::class);
    }
}
