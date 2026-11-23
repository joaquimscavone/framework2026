<?php

namespace App\Middlewares;

use Fmk\Facades\Session;
use Fmk\Interfaces\Middleware;

class NoAutenticateMiddleware implements Middleware
{
    public function check(): bool
    {

        return !Session::getInstance()->isAuthenticated();
    }

    public function handle()
    {
        return route('home')->redirect();
    }
}