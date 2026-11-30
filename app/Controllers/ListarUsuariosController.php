<?php
namespace App\Controllers;
use App\Models\Usuario;
use Fmk\Facades\Controller;
use Fmk\Facades\Session;
class ListarUsuariosController extends Controller {
    public function listar(){
        $usuarios = Usuario::all();
        return view('listar_usuarios', ['usuarios' => $usuarios]);
    }

    public function detalhes($id){
        $usuario = Usuario::buscarPorId($id);
        return view('detalhes', ['usuario' => $usuario]);
    }
}