<?php

namespace Fmk\Facades\Database\Drivers;

use Fmk\Facades\Database\Builder;
use Fmk\Facades\Database\Connection;
abstract class Driver
{

    protected $sql; //armazena a sql que será executada
    protected $data; //armazena os dados de uma sql;

    protected $patramaters; //parametros da conexão

    protected array $patramaters_default = []; //parametros padrões da conexão;

    protected $connection; //conexão do driver;


    public function __construct($patramaters)
    {
        $this->patramaters = array_merge($this->patramaters_default, $patramaters);
    }
    public function getConnection()
    {
        //$dir = 'sqlite:/[YOUR-PATH]/combadd.sqlite';

        //$dbh = new PDO('mysql:host=localhost;dbname=test', $user, $pass);
        if (is_null($this->connection)) {
            $this->connection = Connection::getConnection(
                $this->getDsn(),
                $this->get('username'),
                $this->get('password'),
                $this->get('options'),
            );
        }

        return $this->connection;
    }

    abstract protected function getDsn(): string;
    protected function get($name)
    {
        return $this->patramaters[$name] ?? null;
    }
    //crud
    public function insert($tabela, array $data)
    {
        $columns = implode(', ', array_keys($data));
        $values = ":" . implode(', :', array_keys($data));
        $this->sql = "INSERT INTO $tabela ($columns) 
                     VALUES ($values)";
        $this->data = $data;
        return $this;
    }
    /**
     * Summary of select
     * @param mixed $tabela
     * @param array $columns
     * @param Builder|null $builder
     * @param array $orders ['column' => 'asc']
     * @param int|null $limit
     * @param int|null $offset
     * @return static
     */
    public function select($tabela, array $columns = ['*'], Builder|null $builder = null, array $orders = [], int|null $limit = null, int|null $offset = null)
    {
        $columns = implode(', ', $columns);
        [$where, $wdata] = $this->compilerBuilder($builder);
        $order = $this->compilerOrder($orders);
        $limit = $this->compilerLimit($limit, $offset);
        $this->sql = "SELECT $columns FROM $tabela$where$order$limit;";
        $this->data = $wdata;
        return $this;
    }

    public function delete($tabela, Builder|null $builder = null)
    {

        [$where, $wdata] = $this->compilerBuilder($builder);
        $this->sql = "DELETE FROM $tabela$where;";
        $this->data = $wdata;
        return $this;
    }

    public function update($tabela, array $values, Builder|null $builder = null)
    {
        $sql = "UPDATE $tabela SET";
        $comma = " ";
        foreach($values as $key => $value){
            $sql.="$comma $key = :$key";
            $comma = ", ";
        }
        [$where, $wdata] = $this->compilerBuilder($builder);
        $this->sql = "$sql $where;";
        $this->data = array_merge($wdata, $values);
        return $this;
    }


    protected function compilerLimit(int|null $limit = null, int|null $offset = null)
    {
        if (is_null($limit)) {
            return "";
        }

        $sql = " LIMIT $limit";
        return $sql . ((is_null($offset)) ? "" : " OFFSET $offset");
    }

    protected function compilerOrder(array $orders)
    {
        if (empty($orders)) {
            return '';
        }
        $sql = " ORDER BY ";
        $comma = "";
        foreach ($orders as $column => $order) {
            $sql .= $comma . $column;
            $sql .= (strtoupper($order) === 'DESC') ? " DESC" : " ASC";
            $comma = ', ';
        }
        return $sql;
    }


    protected function compilerBuilder(Builder|null $builder)
    {
        if ($builder && !$builder->empty()) {
            [$sql, $data] = $builder->compiler();
            return [" WHERE $sql", $data];
        }
        return ['', []];
    }


    public function exec()
    {
        $stm = $this->getConnection()->prepare($this->sql);
        $stm->execute($this->data);
        return $stm;
    }

    public function execute($sql, $data)
    {
        $this->sql = $sql;
        $this->data = $data;
        return $this->exec();
    }

    public function getSql()
    {
        return $this->sql;
    }

    public function getData()
    {
        return $this->data;
    }

    public function getSqlPrepare()
    {
        $sql = $this->sql;
        foreach ($this->data as $key => $value) {
            $sql = str_replace(":$key", "'$value'", $sql);
        }
        return $sql;
    }

    public function lastInsertId($tabela){
        return $this->getConnection()->lastInsertId($tabela);
    }

}