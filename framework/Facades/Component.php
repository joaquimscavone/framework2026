<?php

namespace Fmk\Facades;

use Exception;


class Component
{
    protected $view;
    protected $data;


    public function __construct($view_name, array $data = [])
    {
        $this->view = $view_name;
        $this->data = $data;
     
    }

    public function render(array $data = [])
    {
        $view_path = view_path($this->view);
        $data = array_merge($this->data, $data);
        if (file_exists($view_path)) {
            return $this->getContentViewFile($view_path, $data);
        }
        throw new Exception("A view $view_path Não foi encontrada!");

    }

    

    protected function getContentViewFile($view_path, $data)
    {
        ob_start();//guarda tudo    
        extract($data);
        include $view_path;
        return ob_get_clean(); //pega e apaga tudo;
    }

    public function __set($name, $value)
    {
        $this->data[$name] = $value;
    }

    public function __get($name)
    {
        return $this->data[$name] ?? null;
    }

    public function __unset($name)
    {
        unset($this->data[$name]);
    }

    public function __toString()
    {
        return $this->render();
    }


}