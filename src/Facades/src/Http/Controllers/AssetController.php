<?php
namespace Ommania\ThemeLoader\Http\Controllers;


use Illuminate\Routing\Controller;
use Ommania\ThemeLoader\ThemeZipService;
use Illuminate\Support\Str;
use Illuminate\Http\Response;
class AssetController extends Controller
{
    protected ThemeZipService $loader;
    public function __construct(ThemeZipService $loader)
    {
        $this->loader = $loader;
    }


    // GET /theme/{theme}/asset/{any}
    public function asset($theme, $path)
    {
        $content = $this->loader->getFile($theme, 'assets/'.$path);
        if ($content === null) {
            return response('Not Found', 404);
        }


        $mime = 'application/octet-stream';
        if (Str::endsWith($path, ['.css'])) $mime = 'text/css';
        if (Str::endsWith($path, ['.js'])) $mime = 'application/javascript';
        if (Str::endsWith($path, ['.jpg', '.jpeg'])) $mime = 'image/jpeg';
        if (Str::endsWith($path, ['.png'])) $mime = 'image/png';
        if (Str::endsWith($path, ['.svg'])) $mime = 'image/svg+xml';


        return response($content, 200)->header('Content-Type', $mime);
    }
}
