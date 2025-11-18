<?php

namespace Ommania\ThemeLoader\Commands;


use Illuminate\Console\Command;
use Ommania\ThemeLoader\ThemeZipService;
class InvalidateCacheCommand extends Command
{
    protected $signature = 'theme:invalidate {theme}';
    protected $description = 'Invalidate theme cache for provided theme';


    public function handle(ThemeZipService $loader)
    {
        $theme = $this->argument('theme');
        $loader->invalidate($theme);
        $this->info("Invalidated cache for theme: {$theme}");
    }
}
