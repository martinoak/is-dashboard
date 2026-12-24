<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Fortify\Features;
use Symfony\Component\HttpFoundation\Response;

/**
 * While two-factor authentication is switched on, agency staff must set it up before seeing client records.
 */
class RequireTwoFactorForAgency
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (Features::canManageTwoFactorAuthentication() && $user?->isAdmin() && ! $user->hasEnabledTwoFactorAuthentication()) {
            return redirect()->route('security')->with('toast', 'Set up two-factor authentication to continue');
        }

        return $next($request);
    }
}
