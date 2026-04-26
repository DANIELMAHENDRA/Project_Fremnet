<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RateLimitPublic
{
    public function __construct(private RateLimiter $limiter) {}

    /**
     * Batasi request publik: maksimal 60 request per menit per IP.
     * Mencegah abuse dan bot scraper.
     */
    public function handle(Request $request, Closure $next, int $maxAttempts = 60): Response
    {
        $key = 'public:' . $request->ip();

        if ($this->limiter->tooManyAttempts($key, $maxAttempts)) {
            $seconds = $this->limiter->availableIn($key);

            return response()->json([
                'message'     => 'Terlalu banyak request. Coba lagi dalam ' . $seconds . ' detik.',
                'retry_after' => $seconds,
            ], 429);
        }

        $this->limiter->hit($key, 60); // reset tiap 60 detik

        return $next($request);
    }
}
