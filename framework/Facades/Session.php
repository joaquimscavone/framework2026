<?php

namespace Fmk\Facades;

use Fmk\Interfaces\Auth;
use Fmk\Traits\Singleton;


class Session
{
    use Singleton;
    protected static $data_key = 'data'; //outras dados de requisição do usuário;

    protected function __construct()
    {
        session_start();
        if (!isset($_SESSION[self::$data_key])) {
            $_SESSION[self::$data_key] = [];
        }
      
    }
       public function all()
    {
        return $_SESSION[self::$data_key] ?? [];
    }
    public function __get($name){
        return $_SESSION[self::$data_key][$name] ?? null;
    }
    public function __set($key, $value)
    {
        $_SESSION[self::$data_key][$key] = $value;
        $_SESSION[$key] = $value;
    }

    public static function get($key)
    {
        return $_SESSION[self::$data_key][$key] ?? null;
    }
    public static function set($key, $value)
    {
        $_SESSION[self::$data_key][$key] = $value;
    }

    public static function auth(Auth $user){
        $_SESSION[self::$data_key]['auth'] = $user;
    }

    public static function user()
    {
        return $_SESSION[self::$data_key]['auth'] ?? null;
    }

    public static function logout()
    {
        unset($_SESSION[self::$data_key]['auth']);
    }

    public static function isAuthenticated(){
        return isset($_SESSION[self::$data_key]['auth']);
    }
    




}