<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Request as SymfonyRequest;

class TrustProxies
{
    public function handle(Request $request, Closure $next)
    {
        $request->setTrustedProxies(
            ['0.0.0.0/0'], // trust semua proxy (AMAN karena Cloudflare Tunnel)
            SymfonyRequest::HEADER_X_FORWARDED_FOR |
            SymfonyRequest::HEADER_X_FORWARDED_HOST |
            SymfonyRequest::HEADER_X_FORWARDED_PORT |
            SymfonyRequest::HEADER_X_FORWARDED_PROTO
        );

        return $next($request);
    }
}
