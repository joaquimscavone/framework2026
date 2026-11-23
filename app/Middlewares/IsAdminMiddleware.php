<?php

namespace App\Middlewares;

use App\Models\Usuario;
use Fmk\Facades\Session;
use Fmk\Interfaces\Middleware;
class IsAdminMiddleware implements Middleware
{
    public function check(): bool
    {
        $user = Session::user();
        if(!$user){
            return false;
        }
        return Usuario::find($user->id)->isAdmin();

    }

    public function handle()
    {
        return route('home')->redirect();
    }
}