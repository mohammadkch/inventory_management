<?php

namespace App\Support;
use App\Models\Tenant;
use LogicException;

class TenantContext
{

    private ?Tenant $tenant = null;

    public function set(Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function get(): Tenant
    {
        return $this->tenant ?? throw new LogicException('Tenant has not been resolved.');
    }

}
