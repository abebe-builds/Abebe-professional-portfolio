<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Force HTTPS in production — Render terminates TLS at the edge
        // and forwards plain HTTP to the container. Without this, Laravel
        // generates http:// asset URLs which browsers block as mixed content.
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        RateLimiter::for('contact', function (Request $request): array {
            $key = $request->ip() ?? 'unknown';

            $throttleResponse = function (Request $request, array $headers) {
                $retryAfter = max(1, (int) ($headers['Retry-After'] ?? 60));
                $message = $retryAfter > 120
                    ? 'You have reached the hourly inquiry limit. Please try again later or reach out directly via email.'
                    : "Too many inquiry attempts in a short time. Please wait {$retryAfter} seconds before trying again, or reach out directly via email.";

                if ($request->expectsJson() && ! $request->header('X-Inertia')) {
                    return response()->json(['message' => $message], 429, $headers);
                }

                return redirect()
                    ->route('contact')
                    ->withInput()
                    ->withErrors(['throttle' => $message])
                    ->with('error', $message);
            };

            return [
                Limit::perMinute(10)->by($key)->response($throttleResponse),
                Limit::perHour(30)->by($key)->response($throttleResponse),
            ];
        });
    }
}
