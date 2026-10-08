<?php 

namespace Fmk\Facades\Database\Drivers;

class SqLite extends Driver{

    protected function getDsn():string{
        //$dir = 'sqlite:/[YOUR-PATH]/combadd.sqlite';
       
        return "sqlite:".constant('STORAGE_PATH').DIRECTORY_SEPARATOR.$this->get('filename');
    }
}