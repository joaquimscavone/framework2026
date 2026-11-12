<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Pedido extends Model
{
    protected static array $columns = [
        'atendimentos_id',
        'produtos_id',
        'valor_un',
        'quantidade',
        'situacao',
        'saida_data',
        'entrega_data',
    ];


    public function atendimento():Query{
        return $this->belongsTo(Atendimento::class, 'atendimentos_id');
    }

    public function produto():Query{
        return $this->belongsTo(Produto::class, 'produtos_id');
    }

    public function total(){
        return round($this->valor_un * $this->quantidade,2);
    }
}


