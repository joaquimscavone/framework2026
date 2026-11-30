<?php

use Fmk\Facades\Request;
use Fmk\Facades\Session;

if(!function_exists('is_invalid')){
    function is_invalid($name){
        return (Session::previousRequest()?->getValidate($name)?->check() ?? true)?'':' is-invalid';
    }
}

if(!function_exists('errors')){
    function errors($name, $separator = "<br>"){
        return implode($separator,Session::previousRequest()?->getValidate($name)?->getErrors() ?? []);
    }
}