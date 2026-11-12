<?php
use Fmk\Facades\Router;
use App\Controllers\ListarUsuariosController;
use App\Controllers\Users\LoginController;

Router::get('/login',[LoginController::class,'login'])->name('login');
Router::post('/login',[LoginController::class,'logar'])->name('logar');
Router::get('/logout',[LoginController::class,'logout'])->name('logout');
Router::get('/perfil',[LoginController::class,'perfil'])->name('perfil');



Router::get('/',[ListarUsuariosController::class,'listar'])->name('usuarios.listar');
Router::get('/usuario/{id}',[ListarUsuariosController::class,'detalhes'])->name('usuarios.detalhes');