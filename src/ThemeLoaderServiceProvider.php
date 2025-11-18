<?php
namespace Ommania\ThemeLoader;


use Aws\S3\S3Client;
use Illuminate\Support\ServiceProvider;


class ThemeLoaderServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/theme-loader.php', 'theme-loader');


        $this->app->singleton("ommania.theme", function ($app) {
            return new ThemeZipService($app['files'], $app['config']['theme-loader'], $app['filesystem']->disk($app['config']['theme-loader']['disk']));
        });


        $this->app->alias('ommania.theme', ThemeZipService::class);

        $this->app->singleton(MinioThemeService::class, function () {
            return new MinioThemeServiceImpl(new S3Client(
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


        // routes for asset streaming
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');


        // publish commands
        if ($this->app->runningInConsole()) {
            $this->commands([
                Commands\InvalidateCacheCommand::class,
            ]);
        }
    }
}
