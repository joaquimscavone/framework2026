<?php

namespace Fmk\Facades\Database\Drivers;

use Fmk\Facades\Database\Connection;

abstract class Driver{

    protected $sql; //armazena a sql que será executada
    protected $data; //armazena os dados de uma sql;

    protected $patramaters; //parametros da conexão

    protected array $patramaters_default = []; //parametros padrões da conexão;

    protected $connection; //conexão do driver;

    
    public function __construct($patramaters){
        $this->patramaters = array_merge($this->patramaters_default, $patramaters);
    }
    public function getConnection(){
        //$dir = 'sqlite:/[YOUR-PATH]/combadd.sqlite';

        //$dbh = new PDO('mysql:host=localhost;dbname=test', $user, $pass);
        if(is_null($this->connection)){
            $this->connection = Connection::getConnection(
                $this->getDsn(),
                $this->get('username'),
                $this->get('password'),
                $this->get('options'),
            );
        }

        return $this->connection;
    }

    abstract protected function getDsn():string;
    protected function get($name){
        return $this->patramaters[$name] ?? null;
    }

    public function select($tabela, array $columns = ['*']){
       $columns = implode(', ',$columns);
       $this->sql = "SELECT $columns FROM $tabela";
       return $this;
    }

    public function exec(){
        $stm = $this->getConnection()->prepare($this->sql);
        $stm->execute($this->data);
        return $stm;
    }

    public function execute($sql, $data){
        $this->sql = $sql;
        $this->data = $data;
        return $this->exec();
    }

}