<?php

namespace Fmk\Facades;

use Fmk\Facades\Database\DB;

abstract Class Model {
    protected static string $table;

    protected static string $connection_name;

    protected static string $pk = 'id';

    protected static array $columns = ['*'];

    protected array $data = [];

    public function __set($name, $value){
        $this->data[$name] = $value;
    }

    public function __get($name){
        return $this->data[$name] ?? null;
    }
    
    public static function all(){
        return static::query()->get();
    }

    public static function query(){
        return (new DB(static::getConnectionName())->table(static::getTableName()));
    }


    public static function getTableName(){
        if(isset(static::$table)){
            return static::$table;
        }
        return strtolower(basename(str_replace('\\','/',static::class))).'s';
    }
    public static function getConnectionName(){
        if(isset(static::$connection_name)){
            return static::$connection_name;
        }
        return Config::get('database.connection_default');
    }

    public static function find($id){}


}