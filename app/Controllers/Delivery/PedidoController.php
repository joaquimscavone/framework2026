<?php


namespace App\Controllers\Delivery;

use App\Models\Produto;
use Fmk\Facades\Controller;
use Fmk\Facades\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $produtos = Produto::orderAsc('categoria')->orderAsc('nome')->get();
        $bebidas = [];
        $lanches = [];
        $acompanhamentos = [];
        //'Bebidas','Acompanhamentos','Lanches'
        foreach($produtos as $produto){
            if($produto->categoria == 'Bebidas'){
                $bebidas[] = $produto;
            } elseif($produto->categoria == 'Lanches'){
                $lanches[] = $produto;
            } elseif($produto->categoria == 'Acompanhamentos'){
                $acompanhamentos[] = $produto;
            }
        }
        return view('delivery.pedido', 
        
        compact('bebidas', 'lanches', 'acompanhamentos'))->setTemplate('blank');
    }

    public function create(){
        pre(Request::getInstance()->all());
    }
}