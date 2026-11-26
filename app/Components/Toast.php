<?php

namespace App\Components;

use Fmk\Components\Scripts;
use Fmk\Facades\Component;
use Fmk\Facades\Session;

class Toast extends Component{

    public function __construct(){
        parent::__construct('components.toast');
        Scripts::getInstance()->add('toast');
    }

    public function prepareInfo($msg){
        $msg['class'] = 'primary';
        $msg['icon'] = 'info-circle';
        return $msg;
    }
    public function prepareError($msg){
        $msg['class'] = 'danger';
        $msg['icon'] = 'x-circle-fill';
        return $msg;
    }
    public function prepareWarning($msg){
        $msg['class'] = 'warning';
        $msg['icon'] = 'exclamation-circle';
        return $msg;
    }
    public function prepareSuccess($msg){
        $msg['class'] = 'success';
        $msg['icon'] = 'check-circle-fill';
        return $msg;
    }
    public function render(array $data = []){
        $data = Session::flushMessages();
        foreach($data as &$msg){
            switch($msg['type']){
                case 'success':
                    $msg = $this->prepareSuccess($msg);
                    break;
                case 'error':
                    $msg = $this->prepareError($msg);
                    break;
                case  'warning':
                    $msg = $this->prepareWarning($msg);
                    break;
                default: 
                    $msg = $this->prepareInfo($msg);

            }
        }
        return parent::render(['msgs' => $data]);
    }
}