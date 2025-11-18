<?php
namespace Ommania\ThemeLoader\Http\Middleware;


use Closure;
use Ommania\ThemeLoader\ThemeZipService;
use Illuminate\Support\Facades\View;


class InjectTheme
{
    protected ThemeZipService $loader;
    public function __construct(ThemeZipService $loader)
    {
        $this->loader = $loader;
    }

    public function handle($request, Closure $next, $theme = null)
    {
        $theme = $theme ?? $request->header('X-THEME') ?? config('app.name');


        View::share('current_theme', $theme);


        return $next($request);
    }
}
