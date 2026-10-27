<?php 


namespace Fmk\Facades\Database;

use Exception;
use Fmk\Facades\Database\Drivers\Driver;
 
class DB{

    protected $parameters;
    public function __construct($connection_name){
        $database_file = config('app.database_file', 'database');
        $parameters = config($database_file.".".$connection_name);
        if(!isset($parameters['driver'])){
            throw new Exception("Driver é um paramêtro obrigatório para conexão e não foi encontrado no $connection_name");
        }

        if(!array_key_exists($parameters['driver'],constant('DATABASE_DRIVERS'))){
            throw new Exception('O Framework não da suporte ao drive '.$parameters['driver']);
        }
        $this->parameters = $parameters;
    }

    public function getDriver():Driver{
        $drivers = constant('DATABASE_DRIVERS');
        $drive = $drivers[$this->parameters['driver']];
        return new $drive($this->parameters);
    }

    public function exec($sql, array $data = []){
       return $this->getDriver()->execute($sql,$data);
    }

    public function table($table_name){
        return new Query($this->getDriver(), $table_name);
    }
}


