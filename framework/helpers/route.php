<?php

if(!function_exists('route')){
    function route($name,array $paramns = []){
        return \Fmk\Facades\Router::getInstance()->getRouteByName($name, $paramns);
    }
}

