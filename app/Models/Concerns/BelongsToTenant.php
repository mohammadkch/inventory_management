<?php

namespace App\Models\Concerns;

use App\Models\Scopes\TenantScope;
/**
 * @mixin Illuminate\Database\Eloquent\Model
 */
trait BelongsToTenant
{
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());
    }
}
