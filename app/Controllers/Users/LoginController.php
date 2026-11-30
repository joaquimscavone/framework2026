<?php
namespace App\Controllers\Users;

use App\Models\Usuario;
use Fmk\Facades\Controller;
use Fmk\Facades\FlashMessage;
use Fmk\Facades\Request;
use Fmk\Facades\Session;
use Fmk\Facades\Validate;
use Fmk\Rules\MinLength;
use Fmk\Rules\Required;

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
        $email = $request->validate('email', 'E-mail')->required();
        $password = $request->validate('password', 'Senha')->required()->min(8);
        if ($request->validation('Existem erros de preenchimento no formulário')) {
            $user = Usuario::login($email, $password);
            if ($user) {
                FlashMessage::info('Bem vindo!');
                $this->redirect(route('home'));
            }
               FlashMessage::error('Crendenciais inválidas!');
            $this->redirect(route('login'));
        }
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