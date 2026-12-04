<?php
namespace App\Models;

use Fmk\Facades\Model;

class Produto extends Model
{
    protected static array $columns = [
        'nome',
        'descricao',
        'valor_un',
        'unidade_medida',
        'disponivel',
        'imagem',
        'categoria'
    ];

    
}


