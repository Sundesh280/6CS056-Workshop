<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /**
     * Resolve the current resource route name with an admin prefix when under /admin.
     */
    protected function resourceRoute(string $name): string
    {
        return (request()->routeIs('admin.*') ? 'admin.' : '') . $name;
    }
}
