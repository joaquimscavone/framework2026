<?php



if(!function_exists('script')){
    function script($scripts = null){
        $instance = Fmk\Components\Scripts::getInstance();
        if(!is_null($scripts)){
            $scripts = (is_array($scripts))?$scripts:func_get_args(); 
            $instance->add($scripts);
        }
        return $instance;
    }
}