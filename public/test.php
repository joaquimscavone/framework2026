<?php


require '../app/application.php';
$render = view('home');
$render->valor = "R$ 50,00";
$render->item1 = "Invent";
$render->item2 = "Trabalho";
echo $render;