<?php

if(!function_exists('config')){
    function config($name, $default = null){
        return \Fmk\Facades\Config::get($name) ?? $default;
    }
}

