<?php
use Fmk\Facades\Router;
use App\Controllers\ListarUsuariosController;
use App\Controllers\Users\LoginController;

Router::get('/login',[LoginController::class,'login'])->name('login')->middleware(['noauth']);
Router::post('/login',[LoginController::class,'logar'])->name('logar')->middleware(['noauth']);
Router::get('/logout',[LoginController::class,'logout'])->name('logout')->middleware(['auth']);
Router::get('/perfil',[LoginController::class,'perfil'])->name('perfil')->middleware(['auth']);



Router::get('/',[ListarUsuariosController::class,'listar'])->name('home')->middleware(['auth']);
Router::get('/usuario/{id}',[ListarUsuariosController::class,'detalhes'])->name('usuarios.detalhes')->middleware(['auth']);


Router::get('/delivery',[App\Controllers\Delivery\PedidoController::class,'index'])->name('delivery');
Router::post('/delivery',[App\Controllers\Delivery\PedidoController::class,'create'])->name('delivery.create');