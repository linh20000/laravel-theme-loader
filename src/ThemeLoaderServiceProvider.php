<?php
namespace Ommania\ThemeLoader;


use Aws\S3\S3Client;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\Support\Facades\Route;
use Illuminate\Filesystem\Filesystem;

use Ommania\ThemeLoader\Services\Minio;
use Ommania\ThemeLoader\Services\MinioInterface;
use Ommania\ThemeLoader\Services\MinioThemeService;
use Ommania\ThemeLoader\Services\Impl\MinioThemeServiceImpl;
use Ommania\ThemeLoader\Runtime\VirtualViewFinder;
use Ommania\ThemeLoader\Runtime\VirtualBladeEngine;
use Ommania\ThemeLoader\Runtime\VirtualControllerLoader;
use Ommania\ThemeLoader\Runtime\ThemeRuntime;
use Ommania\ThemeLoader\Http\Middleware\InjectTheme;
class ThemeLoaderServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/theme-loader.php', 'theme-loader');
        $this->app->singleton(MinioInterface::class, function () {
            return new Minio(new S3Client(
                config("theme-loader.connection")[config('theme-loader.disk')]
            ));
        });
    }


    public function boot()
    {
        // publish config
        $this->publishes([
            __DIR__.'/../config/theme-loader.php' => config_path('theme-loader.php'),
        ], 'config');
    }
}
