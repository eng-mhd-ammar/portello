<?php

namespace Modules\Domains\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Core\Models\WorkspaceOwnedModel;
use Modules\Domains\Models\DomainVerification;
use Modules\Domains\Models\SslCertificate;
use Modules\Portfolio\Models\Portfolio;

class Domain extends WorkspaceOwnedModel
{

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class, 'portfolio_id');
    }

    public function domainVerifications(): HasMany
    {
        return $this->hasMany(DomainVerification::class);
    }

    public function sslCertificates(): HasMany
    {
        return $this->hasMany(SslCertificate::class);
    }
}
