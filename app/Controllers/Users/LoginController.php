<?php
namespace App\Controllers\Users;

use App\Models\Usuario;
use Fmk\Facades\Request;
use Fmk\Facades\Session;

class LoginController
{
    public function login()
    {
        if (Session::isAuthenticated()) {
            echo 'já logado';
            return;
        }
        return view('users.login')->setTemplate('blank');
    }

    public function logar()
    {
        $request = Request::getInstance();
        $email = $request->email;
        $password = $request->password;
        $user = Usuario::autenticar($email, $password);
        if ($user) {
           Session::auth($user);
           echo 'logou';
        } else {
            echo 'falhou';
        }
    }

    public function logout()
    {
        Session::logout();
        echo 'deslogou';
    }

    public function perfil()
    {
        if ($_SESSION['user'] ?? false) {
           pre(Session::user());
           return;
        }
        echo 'não logado';
    }
}