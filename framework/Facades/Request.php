<?php

namespace Fmk\Facades;

use Dom\ParentNode;
use Fmk\Enums\Methods;
use Fmk\Traits\Singleton;
use Fmk\Traits\Validate;


class Request
{
    use Singleton;
    use Validate;
    protected static $default_request_uri = 'request_uri';
    protected $uri; //url que o usuário chamou nessa requisição;
    protected $method; //método que usuário utilizou GET|POST;
    protected $data; //outras dados de requisição do usuário;
    public $session;
    protected function __construct()
    {
        $session = Session::getInstance();
        $this->uri = $_GET[static::requestUriKey()] ?? '/';
        $this->method =
            ($_SERVER['REQUEST_METHOD'] === Methods::GET->value)
            ? Methods::GET : Methods::POST;
        $this->data = $_REQUEST;
        unset($this->data[static::requestUriKey()]);
    }
    protected static function requestUriKey()
    {
        return defined('REQUEST_URI_KEY')
            ? constant('REQUEST_URI_KEY')
            : self::$default_request_uri;
    }

    public function exec()
    {
        $route = Router::getInstance()->getRouterByUri($this->uri,$this->method);
        if ($route) {
           return $route->exec();
        } else {
            Router::error404();
        }
    }

    public function input($key)
    {
        return $this->data[$key] ?? null;
    }

    public function all()
    {
        return $this->data;
    }

    public function method()
    {
        return $this->method;
    }

    public function uri()
    {
        return $this->uri;
    }

    public function __get($name){
        return $this->data[$name] ?? null;
    }

    public function hash(){
        return md5(implode('',$this->all()));
    }

    public static function back(){
        $previous = Session::previousRequest();
        if($previous){
            $router = Router::getInstance();
            $route  = $router->getRouterByUri($previous->uri, $previous->method);
            if($route){
                $route->setParamns($previous->all());
                $route->redirect();
            }
        }
        header("Location: /");
        exit;
    }

    public function validation($message = "Existem erros na requisição."){
        if(!$this->checkValidate()){
            FlashMessage::error($message,'Erro de validação de dados');
            $this->back();
        }
        return true;
    }



}