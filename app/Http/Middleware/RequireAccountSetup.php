<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RequireAccountSetup
{
    public function handle(Request $request, Closure $next)
    {
        $destination = $request->user()->homeRoute();
        $allowed = $destination === 'account.setup' ? [$destination] : [$destination, 'application.*'];
        if (in_array($destination, ['account.setup', 'employer.pending', 'company.pending', 'institution.pending'], true) && !$request->routeIs($allowed)) {
            return redirect()->route($destination);
        }
        $user = $request->user();
        $statusColumn = $user->verificationColumn();
        $ownPendingRoute = str_replace('_verification_status', '.pending', $statusColumn);
        if ($request->routeIs($ownPendingRoute) && $user->$statusColumn === 'verified') {
            return redirect()->route($destination);
        }
        abort_if($request->routeIs('employer.pending', 'company.pending', 'institution.pending') && !$request->routeIs($destination), 403);

        return $next($request);
    }
}
