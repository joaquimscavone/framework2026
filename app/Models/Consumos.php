<?php

namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Consumos extends Model{
    protected static array $columns = [
        'atendimentos_id',
        'valor_pedidos',
        'taxa_servico',
        'valor_desconto',
        'valor_pago',
        'pagamento_data'
    ];

    public function atendimento():Query{
        return $this->belongsTo(Atendimento::class, 'atendimentos_id');
    }

    public function delete(){
        throw new \Exception("Delete não pode ser realizado em uma view");
    }


    public function save(array $data = []){
        throw new \Exception("Save não pode ser realizado em uma view");
    }
}