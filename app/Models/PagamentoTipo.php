<?php

namespace App\Models;

use Fmk\Facades\Model;

class PagamentoTipo extends Model{
    protected static $table = 'pagamentos_tipos';

     protected static array $columns = ['descricao'];

     
}