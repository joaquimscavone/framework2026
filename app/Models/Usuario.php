<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;
use Fmk\Facades\Session;
use Fmk\Interfaces\Auth;

class Usuario extends Model implements Auth
{
    public function pessoa(): Query
    {
        return $this->belongsTo(Pessoa::class, 'pessoas_id');
    }


    public function isActive()
    {
        return boolval($this->ativo);
    }

    public static function autenticar($email, $password)
    {
        $user = self::where('email', '=', $email)->first();
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return null;
    }

    public function logout()
    {
        $pk = self::$pk;
        if($this->$pk === Session::user()->$pk) {
            Session::logout();
        }
    }

    public static function login(string $email, string $password)
    {
        $user = self::autenticar($email, $password);
        if($user){
            Session::auth($user);
            return $user;
        }
        return false;
    }

    public function isAdmin()
    {
        return boolval($this->admin);
    }

}


