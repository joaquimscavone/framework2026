<?php


require '../app/application.php';
 
use App\Models\Usuario;
// Usuario::create([
//     'email' => 'test@example.com',
//     'password' => password_hash('password123', PASSWORD_DEFAULT),
//     'ativo' => 1,
//     'pessoas_id' => 1,
//     'cpf' => '12345678900'
// ]);
session_start();
// $_SESSION['user'] = Usuario::find(2);
$usuario = $_SESSION['user'];
pre($usuario);