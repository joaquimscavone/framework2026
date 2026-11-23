<?php

namespace Fmk\Middlewares;

use Fmk\Interfaces\Middleware;
use Fmk\Facades\Request;
use Fmk\Facades\Session;

class CSRFMiddleware implements Middleware 
{

    public function check(): bool
    {
        // Implement your CSRF check logic here
        $request = Request::getInstance();
        $session_request = Session::request();
        if ($request->method() === 'POST') {
           return CSRF::getInstance()->validateToken($request->get(CSFR::TOKEN_KEY));
        }
        return true;
    }

    public function handle(){
        return Router::error403('CSRF token validation failed');
    }
}