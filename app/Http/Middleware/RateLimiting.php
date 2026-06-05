<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class RateLimiting
{
    protected int $maxRequests = 60;
    protected int $decaySeconds = 60;

    public function handle(Request $request, Closure $next): Response
    {
        $key = 'rate_limit:' . $request->ip();
        $maxRequests = $this->maxRequests;

        // Use atomic increment - Cache::add only succeeds if key doesn't exist
        $added = Cache::add($key, 0, $this->decaySeconds);

        // Atomically increment the counter
        $currentCount = Cache::increment($key);

        // If increment returned false or failed, allow the request through gracefully
        if ($currentCount === false) {
            return $next($request);
        }

        if ($currentCount > $maxRequests) {
            return response()->json([
                'error' => 'Too Many Requests',
                'message' => 'Rate limit exceeded. Please try again later.',
            ], 429)->withHeaders([
                'X-RateLimit-Limit' => $maxRequests,
                'X-RateLimit-Remaining' => 0,
                'Retry-After' => $this->decaySeconds,
            ]);
        }

        $response = $next($request);

        $response->headers->set('X-RateLimit-Limit', (string) $maxRequests);
        $response->headers->set('X-RateLimit-Remaining', (string) max(0, $maxRequests - $currentCount));

        return $response;
    }
}
