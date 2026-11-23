<?php


namespace Fmk\Middlewares;

use Fmk\Enums\Methods;
use Fmk\Facades\Request;
use Fmk\Facades\Session;
use Fmk\Interfaces\Middleware;

class DuplicateRequestGuardMiddleware implements Middleware
{
    public function check(): bool
    {
       $request = Request::getInstance();
       if($request->method === Methods::POST->value){
            $previous_request = Session::request();
            return $request->method() != $previous_request->method()
            || $request->uri() != $previous_request->uri()
            || $request->hash() != $request->hash();
       }
        return true;
    }

    public function handle()
    {
        return Request::back();
    }
}