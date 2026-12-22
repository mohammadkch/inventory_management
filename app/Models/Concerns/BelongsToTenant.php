<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Model
 */
trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function (Model $model) {
            $model->tenant_id = app(TenantContext::class)->get()->id;
        });
    }
}
