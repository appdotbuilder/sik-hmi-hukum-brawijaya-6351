<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureProfileComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Only check for kader role
        if ($user && $user->isKader()) {
            $profile = $user->kaderProfile;
            
            // If profile doesn't exist or is not complete, redirect to profile edit
            if (!$profile || !$profile->profile_completed) {
                // Allow access to profile edit and logout routes
                if (!$request->routeIs('profile.edit', 'profile.update', 'profile.upload-photo', 'logout')) {
                    return redirect()->route('profile.edit')
                        ->with('warning', 'Harap lengkapi profil Anda terlebih dahulu.');
                }
            }
        }

        return $next($request);
    }
}