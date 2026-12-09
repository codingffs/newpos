<?php

namespace App\Support\Menus;

use Illuminate\Support\Facades\Facade;

class MenuFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'menus';
    }
}
