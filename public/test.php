<?php


require '../app/application.php';
use App\Models\Atendimento;
use App\Models\Pessoa;
use App\Models\Usuario;

$atendimento = Atendimento::find(32);
foreach($atendimento->pedidos as $pedido){
    $total = ($pedido->valor_un * $pedido->quantidade);
    echo "$pedido->id {$pedido->produto->nome} $pedido->valor_un x $pedido->quantidade ------------- $total <hr/>";
}