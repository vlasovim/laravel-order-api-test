<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response as BaseResponse;

class RateLimitByIP
{
    use ApiResponse;

    public function handle(
        Request $request,
        Closure $next,
        int     $maxAttempts = 60,
        int     $decaySeconds = 60,
        string  $prefix = 'throttle'
    ): BaseResponse
    {
        $key = "{$prefix}:{$request->ip()}";

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            return $this->tooManyAttemptsResponse($key, $maxAttempts);
        }

        RateLimiter::hit($key, $decaySeconds);

        $remaining = $maxAttempts - RateLimiter::attempts($key);

        return $next($request)->withHeaders([
            'X-RateLimit-Limit'     => $maxAttempts,
            'X-RateLimit-Remaining' => max(0, $remaining),
        ]);
    }

    private function tooManyAttemptsResponse(string $key, int $max): BaseResponse
    {
        $seconds = RateLimiter::availableIn($key);

        return $this->errorResponse(
            message: 'Too many requests. Please try again later.',
            status: BaseResponse::HTTP_TOO_MANY_REQUESTS,
            data: ['retry_after' => $seconds]
        )->withHeaders([
            'X-RateLimit-Limit'     => $max,
            'X-RateLimit-Remaining' => 0,
            'Retry-After'           => $seconds,
        ]);
    }
}
