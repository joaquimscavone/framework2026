<?php
namespace App\Controllers\Users;

use App\Models\Usuario;
use Fmk\Facades\Controller;
use Fmk\Facades\FlashMessage;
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
        $error = false;
        if(empty($email)){
            FlashMessage::error('E-mail inválido!');
            $error = true;
        }
        if(empty($password)){
            Session::flashMessage('A senha não pode ser em branco','sucesso','Falha de autenticação');
            $error = true;
        }
        if($error){
            return $request->back();
        }

        $user = Usuario::login($email, $password);
        if($user){
            FlashMessage::info('Bem vindo!');
            $this->redirect(route('home'));
        }
        $this->redirect(route('login'));
    }

    public function logout()
    {
        Session::logout();
        FlashMessage::info('Até Mais!');
        $this->redirect(route('login'));
    }

    public function perfil()
    {
        
    }
}