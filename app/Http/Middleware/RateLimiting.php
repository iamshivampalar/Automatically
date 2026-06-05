<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RateLimiting
{
    protected int $maxRequests = 60;
    protected int $decayMinutes = 1;

    public function handle(Request $request, Closure $next): Response
    {
        $key = 'rate_limit:' . $request->ip();
        $maxRequests = $this->maxRequests;
        $decaySeconds = $this->decayMinutes * 60;

        $currentCount = (int) Cache::get($key, 0);

        if ($currentCount >= $maxRequests) {
            return response()->json([
                'error' => 'Too Many Requests',
                'message' => 'Rate limit exceeded. Please try again later.',
            ], 429)->withHeaders([
                'X-RateLimit-Limit' => $maxRequests,
                'X-RateLimit-Remaining' => 0,
                'Retry-After' => $decaySeconds,
            ]);
        }

        if ($currentCount === 0) {
            Cache::put($key, 1, $decaySeconds);
        } else {
            Cache::increment($key);
        }

        $response = $next($request);

        $response->headers->set('X-RateLimit-Limit', (string) $maxRequests);
        $response->headers->set('X-RateLimit-Remaining', (string) max(0, $maxRequests - $currentCount - 1));

        return $response;
    }
}
