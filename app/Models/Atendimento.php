<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Atendimento extends Model
{
    public function pedidos():Query{
        return $this->hasMany(Pedido::class, 'atendimentos_id');
    }

    public function pessoa():Query{
        return $this->belongsTo(Pessoa::class, 'pessoas_id');
    }

    public function total(){
        $total = 0;
        foreach($this->pedidos as $pedido){
            $total +=$pedido->total();
        }
        return round($total,2);
    }

    public function addPedido($id_produto, $quantidade){
        $pedido = Pedido::create([
            'produtos_id' => $id_produto,
            'quantidade' => $quantidade,
            'atendimentos_id' => $this->id
        ]);
        return $pedido;
    }

    public function setCliente($pessoas_id){
        $this->pessoas_id = $pessoas_id;
        $this->save();
    }

    


}


