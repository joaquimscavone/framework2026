<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Pedido extends Model
{
    public function atendimento():Query{
        return $this->belongsTo(Atendimento::class, 'atendimentos_id');
    }

    public function produto():Query{
        return $this->belongsTo(Produto::class, 'produtos_id');
    }
}


