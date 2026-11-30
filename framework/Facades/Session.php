<?php

namespace Fmk\Facades;

use Fmk\Interfaces\Auth;
use Fmk\Traits\Singleton;


class Session
{
    use Singleton;
    protected static $data_key = 'data'; //outras dados de requisição do usuário;
    protected static $request_key = 'request'; 
    protected static $previous_request_key = 'previous_request'; 

    protected static $flash_message_key = 'flash_message';

    //dados da requisição anterior do usuário;
    protected function __construct()
    {
        if(defined('SESSION_NAME')){
            session_name(constant('SESSION_NAME'));
        }else{
            session_name(urlencode(constant('APPLICATION_NAME')));
        }
        session_start();
        
        if (!isset($_SESSION[self::$data_key])) {
            $_SESSION[self::$data_key] = [];
            $_SESSION[self::$flash_message_key] = [];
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

    public static function request()
    {
        return $_SESSION[self::$request_key] ?? null;
    }
    
    public static function previousRequest()
    {
        return $_SESSION[self::$previous_request_key] ?? null;
    }
    
    public static function swapRequest()
    {
        $_SESSION[self::$previous_request_key] = $_SESSION[self::$request_key] ?? null;
        $_SESSION[self::$request_key] = Request::getInstance();
    }

    public static function flashMessage($message, $type = 'info', $title=null){
        $msgs = $_SESSION[self::$flash_message_key];
        $msgs[] = compact('message','type','title');
        $_SESSION[self::$flash_message_key] = $msgs;
    }
    public static function flushMessages(){
        $msgs = $_SESSION[self::$flash_message_key];
        $_SESSION[self::$flash_message_key] = [];
        return $msgs;

    }
    
    public function flush($name){
        $flush = $this->$name;
        unset($this->$name);
        return $flush;
    }



}