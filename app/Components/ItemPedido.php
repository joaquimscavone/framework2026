<?php

namespace App\Components;

use App\Models\Produto;
use Fmk\Facades\Component;

class ItemPedido extends Component
{
    
    public function __construct(Produto $produto)
    {
        parent::__construct('components.item-pedido', $produto->toArray());
    }
}