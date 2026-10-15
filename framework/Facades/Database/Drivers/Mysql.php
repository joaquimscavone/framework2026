<?php 

namespace Fmk\Facades\Database\Drivers;
 
class Mysql extends Driver{
    protected array $patramaters_default = [
        'port' => 3306,
        'host' => 'localhost',
        'options' => [\PDO::MYSQL_ATTR_INIT_COMMAND, 'SET NAMES utf8']
    ];

    protected function getDsn():string{
       
        return "mysql:host="
                .$this->get('host').
                ";dbname=".$this->get('dbname');
    }
}