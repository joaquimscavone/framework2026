<?php

namespace Fmk\Facades\Database;

use Exception;
use Fmk\Facades\Database\Drivers\Driver;
use PDO;

class Query
{
    protected Driver $driver;
    protected $tabela;
    protected Builder $builder;
    protected $limit;
    protected $offset;
    protected $orders = [];
    protected $columns = ['*'];

    public function __construct(Driver $driver, $tabela)
    {
        $this->driver = $driver;
        $this->tabela = $tabela;
        $this->builder = new Builder();
    }

    public function get()
    {
        $stm = $this->driver->select(
            $this->tabela,
            $this->columns,
            $this->builder,
            $this->orders,
            $this->limit,
            $this->offset,
        )->exec();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }

    public function first(){
         $stm = $this->driver->select(
            $this->tabela,
            $this->columns,
            $this->builder,
            $this->orders,
            1,
            $this->offset,
        )->exec();
        return $stm->fetch(PDO::FETCH_ASSOC);
    }

    public function lastInsertId(){
        return $this->driver->lastInsertId($this->tabela);
    }

    public function insert(array $data){
        $this->driver->insert($this->tabela, $data)->exec();
        return $this->lastInsertId();
    }

    public function update(array $data){

        if($this->builder->empty()){
            throw new Exception('Você não pode fazer um update sem where!');
        }
        return $this->driver->update(
            $this->tabela,
            $data,
            $this->builder
            )->exec();
        
    }
    public function delete(array $data){

        if($this->builder->empty()){
            throw new Exception('Você não pode fazer um delete sem where!');
        }
        return $this->driver->delete(
            $this->tabela,
            $this->builder
            )->exec();
        
    }





    public function select($columns){
        $this->columns = (is_array($columns)?$columns:func_get_args());
        return $this;
    }

    public function where($column, $operator, $value){
        $this->builder->where($column, $operator, $value);
        return $this;
    }
    public function orWhere($column, $operator, $value){
        $this->builder->orWhere($column, $operator, $value);
        return $this;
    }

    private function  order($column, $order = 'asc'){
        $this->orders[$column] = $order;
        return $this;
    }

    public function orderAsc($column){
        return $this->order($column);
    }

    public function orderDesc($column){
        return $this->order($column, 'desc');
    }

    public function limit(int $limit, int|null $offset = null){
        $this->limit = $limit;
        $this->offset = $offset;
        return $this;
    }

  

}