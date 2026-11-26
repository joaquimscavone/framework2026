<?php

if(!function_exists('component')){
    function component($name, $data = []){
     
        
        $components = array_merge(require constant('FMK_CONFIGS_PATH').DIRECTORY_SEPARATOR."components.php",config("components"));
        if(!array_key_exists($name, $components) || !class_exists($components[$name])) {
            throw new \Exception("Component class '$name' not found.");
        }
        //criar a classe passando o data para o contrutor, o data tem que ser quebrado posicao 1 é  aposicao 1 do construtor e sucessivamente, apos criar a classe chamar o metodo render passando o data para ele, apos isso retornar o resultado do render
        return  new $components[$name](...array_values($data));
    }
}