<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Atendimento extends Model
{
    public function pedidos():Query{
        return $this->hasMany(Pedido::class, 'atendimentos_id');
    }
}


