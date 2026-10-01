<?php


if(!function_exists('template_path')){
    function template_path($template_name){
        $template_name = str_replace('.',DIRECTORY_SEPARATOR,$template_name);
        return constant('TEMPLATES_PATH').DIRECTORY_SEPARATOR.$template_name.'.'.constant('TEMPLATES_EXT');
    }
}

if(!function_exists('view_path')){
    function view_path($view_name){
        $view_name = str_replace('.',DIRECTORY_SEPARATOR,$view_name);
        return constant('VIEWS_PATH').DIRECTORY_SEPARATOR.$view_name.'.'.constant('VIEWS_EXT');
    }
}

if(!function_exists('view')){
    function view($view_name, array $data = []){
        return new Fmk\Facades\View($view_name, $data);
    }
}