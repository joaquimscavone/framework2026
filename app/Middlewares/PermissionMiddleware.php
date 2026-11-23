<?php

namespace App\Middlewares;

use App\Models\Usuario;
use Fmk\Facades\Session;
use Fmk\Interfaces\Middleware;

class CaixaMiddleware implements Middleware
{

    public function check(): bool
    {
        return Usuario::find(Session::user()->id)->isCaixa();
    }

    public function handle()
    {
        route('login')->redirect();
    }
}