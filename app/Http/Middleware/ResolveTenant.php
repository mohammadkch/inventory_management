<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

use App\Support\TenantContext;

class ResolveTenant
{

    public function __construct(
        private readonly TenantContext $tenant_context
    )
    {}

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $tenant_id = $request->header('X-Tenant-ID');
        if((int) $tenant_id < 1 || !ctype_digit((string) $tenant_id)) {
             return response()->json([
                'message' => 'A valid X-Tenant-ID header is required.',
            ], 400);
        }

        $tenant = Tenant::find($tenant_id);
        if(!$tenant) {
            return response()->json([
                'message' => 'Tenant not found.',
            ], 404);
        }

        $this->tenant_context->set($tenant);

        return $next($request);
    }
}
