<?php

namespace Fmk\Traits;

use Fmk\Facades\Validate as FacadesValidate;

trait Validate{
    protected $validates = [];

    public function validate($name, $label = null){
        $label = (empty($label))?$name:$label;
        return $this->validates[$name] = new FacadesValidate($label,$this->$name);
    }

    public function checkValidate(){
        $validation = true;
        foreach($this->validates as $field){
            if(!$field->check()){
                $validation = false;
            }
        }
        return $validation;
    }

    public function getValidate($name){
        return $this->validates[$name] ?? null;
    }
}