<?php

namespace App\Middlewares;

use Fmk\Facades\Session;
use Fmk\Interfaces\Middleware;

class AutenticateMiddleware implements Middleware
{
    public function check(): bool
    {

        return Session::getInstance()->isAuthenticated();
    }

    public function handle()
    {
        route('login')->redirect();
    }
}