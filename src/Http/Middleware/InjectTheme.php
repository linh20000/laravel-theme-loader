<?php
namespace Ommania\ThemeLoader\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Ommania\ThemeLoader\Services\ThemeLoaderService;

class InjectTheme
{
    public function handle(Request $request, Closure $next)
    {
        $themeName = tenant("theme");

        if (!$themeName) {
            return $next($request);
        }
        app(ThemeLoaderService::class)->loadTheme($themeName);
        return $next($request);
    }
}
