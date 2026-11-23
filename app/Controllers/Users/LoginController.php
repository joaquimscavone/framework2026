<?php
namespace App\Controllers\Users;

use App\Models\Usuario;
use Fmk\Facades\Controller;
use Fmk\Facades\Request;
use Fmk\Facades\Session;

class LoginController extends Controller
{
    public function __construct()
    {
        
    }
    public function login()
    {
        return view('users.login')->setTemplate('blank');
    }

    public function logar()
    {
        $request = Request::getInstance();
        $email = $request->email;
        $password = $request->password;
        $user = Usuario::login($email, $password);
        if($user){
            $this->redirect(route('home'));
        }
        $this->redirect(route('login'));
    }

    public function logout()
    {
        Session::logout();
        $this->redirect(route('login'));
    }

    public function perfil()
    {
        
    }
}