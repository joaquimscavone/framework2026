<?php

namespace Fmk\Facades\Database;

use Closure;

class Builder
{
    protected $wheres = [];
    /**
     * Summary of where
     * @param string|Closure $column Coluna do where ou uma closure: function ($query){ $query->where('name','like','joão%')}
     * @param string|null $operador = >= <= <> 
     * @param mixed $value valor buscado
     * @param mixed $boolean AND ou OR
     * @return static
     */
    public function where(string|Closure $column, string|null $operador = null, $value = null, $boolean = 'and')
    {
        if($column instanceof Closure){
            $query = new self();
            $column($query);
            $type='nested';
            $this->wheres[] = compact('type','query','boolean');
            return $this;
        }
        $type = 'basic';
        $this->wheres[] = compact('type', 'column', 'operador', 'value', 'boolean');
        return $this;
    }

    public function orWhere(string|Closure $column, string|null $operador = null, $value = null)
    {
        return $this->where($column, $operador, $value, 'or');
    }

    public function compiler()
    {
        if (count($this->wheres)) {
            return $this->compilerBuilder();
        }
        return ['', []];
    }

    protected function compilerBuilder($prefix = '_w_')
    {
        $sql = [];
        $data = [];
        foreach ($this->wheres as $key => $where) {
            if($where['type'] == 'basic'){
                  $condition = "{$where['column']} {$where['operador']} :$prefix$key";
                  $data["$prefix$key"] = $where['value'];
            }else{
                [$nested, $nesteddata] = $where['query']->compilerBuilder($prefix.$key."_w_");
                $condition = "( $nested )";
                $data = array_merge($data,$nesteddata);
            }
          
            if ($key) {
                $condition = strtoupper($where['boolean']) . " $condition";
            }

            $sql[] = $condition;
            


        }
        return [implode(' ', $sql), $data];
        //where nome like 
    }

    public function empty(){
        return empty($this->wheres);
    }
}