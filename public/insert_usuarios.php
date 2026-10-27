<?php

require '../app/application.php';

use Fmk\Facades\Database\Drivers\Mysql;
use Fmk\Facades\Database\Query;
$driver = new Mysql([
    'username' => 'aluno',
    'password' => 'aula123',
    'dbname' => 'aula',
    'host' => 'db'
]);




function getNome()
{
    $nome = [
        'Ana Paula',
        'Ana Clara',
        'Ana Luiza',
        'Ana Júlia',
        'Ana Maria',
        'Carlos',
        'Bruno',
        'Carla',
        'Joao',
        'Maria',
        'Pedro',
        'Julia',
        'Lucas',
        'Fernanda'
    ];

    $sobrenome = [
        'Silva',
        'Oliveira',
        'Souza',
        'Lima',
        'Santos',
        'Pereira',
        'Costa',
        'Rodrigues',
        'Almeida',
        'Nascimento',
        'Meireles',
        'Mendes',
        'Gomes',
        'Carvalho',
        'Soares',
        'Pinho',
        'Pinheiro',
        'Guimarães',
        'Borges',
        'Ferreira',
        'Ferrari',
        'Machado'
    ];

    $newnome = $nome[rand(0, count($nome) - 1)];
    $sobrenome1 = $sobrenome[rand(0, count($sobrenome) - 1)];
    $sobrenome2 = $sobrenome[rand(0, count($sobrenome) - 1)];
    while ($sobrenome1 == $sobrenome2) {
        $sobrenome2 = $sobrenome[rand(0, count($sobrenome) - 1)];
    }
    return "$newnome $sobrenome1 $sobrenome2";

}

set_time_limit(2000);

$x = 0;
$y = 10000;
do {
    $usuarios = new Query($driver, 'usuarios');
    $nome = getNome();
    $user = $usuarios->where('nome', '=', $nome)->first();
    if (!$user) {
        $usuarios->insert([
            'nome' => $nome,
            'email' => str_replace(" ", '.', $nome) . "@gmail.com",
            'senha' => password_hash(bin2hex(random_bytes(25)), PASSWORD_DEFAULT)
        ]);
        $x++;
    }
    $y--;
}while ($x < 1000 && $y);

$usuarios = new Query($driver, 'usuarios');
pre($usuarios->orderAsc('nome')->get());

