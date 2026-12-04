<?php

namespace Fmk\Facades;

use Exception;
use Fmk\Facades\Database\DB;
use Fmk\Facades\Database\Query;
use ReflectionMethod;

abstract Class Model {
    protected static string $table;

    protected static string $connection_name;

    protected static string $pk = 'id';

    protected static array $columns = ['*'];

    protected array $data = [];
    protected array $old = [];

    protected $relationships = [];

    protected $__exists__;



    public function __construct(){
        $this->__exists__ = !empty($this->data);
        $this->old = $this->data;
    }

    public function __set($name, $value){
        $this->data[$name] = $value;
    }

    public function __get($name){
        return $this->data[$name] ?? $this->checkRelationShip($name);
    }
    
    public static function all(){
        return static::query()->get();
    }

    public static function query(){
        return (new DB(static::getConnectionName())->table(static::class));
    }

    public static function __callStatic($method, $args){
        if(method_exists(Query::class, $method)){
            return call_user_func_array([static::query(), $method], $args);
        }
        throw new Exception("Método $method não encontrado!");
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

    public static function find($id){
        return static::query()->select(static::getColumns())
        ->where(static::$pk,'=',$id)->first();
    }

    protected static function getColumns(){
        return static::$columns;
    }

    public static function create(array $data){
        $id = static::query()->insert($data);
        if($id){
            return static::find($id);
        }
        return null;
    }

    public function isStorage(){
        return $this->__exists__;
    }

    public function save(array $data = []){
        $this->data = array_merge($this->data, $data);
        $pk = static::$pk;
        $data = $this->data;
        unset($data[$pk]);
        if($this->isStorage()){
            return $this->update($pk, $data);
        }
        return $this->insert($pk, $data);
    }

    protected function update($pk, array $data){
        static::query()->where($pk,'=',$this->$pk)->update($data);
        return true;
    }

    protected function insert($pk, array $data){
        $id = static::query()->insert($data);
        $this->$pk = $id;
        $this->__exists__ = true;
    }

    public function old($name = null){
        if(isset($name)){
            return $this->old[$name] ?? null;
        }
        return $this->old;
    }
    
    public function delete(){
        $pk = static::$pk;
        if($this->isStorage()){
            static::query()->where($pk, '=', $this->$pk)->delete();
        }
        $this->__exists__ = false;
        return true;
    }

 
    // 
    /**
     * Relacionamento de 1 - 1 onde a chave estrageira está na propria classe;
     * @param mixed $related_class classe relacionada
     * @param mixed $local_key nome da chave estrangeira na tabela atual;
     */
    public function belongsTo($related_class, $local_key):Query{
        return $related_class::where($related_class::$pk, '=', $this->$local_key)->setCallback('first');
    }


    // 
    /**
     * Relacionamento de 1 - 1 onde a chave estrageira está na outra classe;
     * @param mixed $related_class classe relacionada
     * @param mixed $foregin_key nome da chave estrangeira na outra tabela;
     */
    public function hasOne($related_class, $foregin_key):Query{
        //pessoa eu quero usuario
        return $related_class::where($foregin_key, '=', $this->{static::$pk})->setCallback('first');
    }


    

    /**
     * Relacionamento 1 - n onde a chave estrangeira está na outra classe;
     * @param mixed $related_class Classe
     * @param mixed $foregin_key Chave na classe filha.
     */
    public function hasMany($related_class, $foregin_key):Query{
        return $related_class::where($foregin_key, '=', $this->{static::$pk})->setCallback('get');
    }


    public function checkRelationShip($name){
        if(array_key_exists($name, $this->relationships)){
            return $this->relationships[$name];
        }

        if(method_exists($this, $name)){
            $reflectionMethod = ReflectionMethod::createFromMethodName(static::class."::".$name);
            if($reflectionMethod->getReturnType() == Query::class){
                $this->relationships[$name] = $this->$name()->exec();
                return $this->relationships[$name];
            }
        }
        return null;
    }

    public function toArray(){
        return $this->data;
    }


    



}