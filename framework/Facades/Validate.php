<?php


namespace Fmk\Facades;

use Fmk\Initialize;
use Fmk\Interfaces\Rule;

class Validate{
    protected array $errors = [];
    protected $value;
    protected $name;
    protected static $rules;

    public function __construct($name, $value){
        $this->name =$name;
        $this->value = $value;
    }

    public function getRules(){
        if(is_null(self::$rules)){
            self::$rules = array_merge(Initialize::config('rules'),config('rules',[]));
        }
        return self::$rules;
    }

    public function addError($erro){
        $this->errors[] = $erro;
        return $this;
    }

    public function getErrors(){
        return $this->errors;
    }

    public function getValue(){
        return $this->value;
    }

    public function check(){
        return empty($this->errors);
    }

    public function validate(Rule $rule){
        if(!$rule->passes($this->value)){
            $this->addError($rule->error($this->name));
        }
        return $this;
    }

    public function __call($method, $args){
        $rules = $this->getRules();
        if(isset($rules[$method])){
            $class = $rules[$method];
            $reflection = new \ReflectionClass($class);
            $rule = $reflection->newInstanceArgs($args);
            return $this->validate($rule);
        }
        throw new \Exception("Regra de validação $method não encontrada");
    }

    public function __toString(){
        return (string) $this->getValue();
    }








}