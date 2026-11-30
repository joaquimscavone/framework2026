<?php

namespace Fmk\Components;
use Fmk\Facades\Component;
use Fmk\Traits\Singleton;

class Scripts extends Component{
    
    
    protected static $scripts = [];
    use Singleton;

    protected function __construct($file_name = 'scripts'){
        $scripts_file = config($file_name);
        foreach($scripts_file as &$script){
            if(!is_array($script)){
                $script = ['script'=>$script, 'use' => false];
            }
        }
        self::$scripts = $scripts_file;
    }

    public function add($scripts){
        $scripts = (is_array($scripts))?$scripts:func_get_args();
        foreach($scripts as $script){
            if(!array_key_exists($script, self::$scripts)){
                throw new \Exception("O Script $script não foi encontrado");
            }
            self::$scripts[$script]['use'] = true;
        }

    }


    public function render(array $data = []){
        if(!empty($data)){
            $this->add($data);
        }
        ob_start();
        foreach(self::$scripts as $script){
            if($script['use']){
                echo $this->renderScript($script['script'], $script['crossorigin'] ?? null);
            }
        }
        return ob_get_clean();
    }

    protected function renderScript($src, $crossorigin = null){
        $crossorigin = ($crossorigin)?" crossorigin='$crossorigin'":'';
        return "<script src='$src'$crossorigin></script>\n";
    }

    

}