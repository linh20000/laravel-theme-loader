<?php
namespace Ommania\ThemeLoader\Facades;


use Illuminate\Support\Facades\Facade;


class ThemeLoader extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'ommania.theme';
    }
}
