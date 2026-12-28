<?php

namespace App\Http\Middleware;

use App\Support\VisitTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Sessiya saqlanishidan oldin yozamiz (manba keyingi sahifalarga o'tishi uchun)
        if (VisitTracker::shouldTrack($request, $response)) {
            VisitTracker::record($request);
        }

        return $response;
    }
}
