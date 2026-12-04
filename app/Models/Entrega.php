<?php

namespace App\Models;

use Fmk\Facades\Model;

class Entrega extends Model
{
    protected $columns = [
        'atendimentos_id',
        'pagamentos_tipos_id',
        'nome_solicitante',
        'contato_solicitante',
        'logradouro',
        'numero',
        'setor',
        'cidade',
        'cep',
        'complemento',
        'referencia',
        'tipo_pagamento',
        'forma_pagamento',
    ];


    public function atendimento(){
        return $this->belongsTo(Atendimento::class, 'atendimentos_id');
    }

    public function pagamentoTipo(){
        return $this->belongsTo(PagamentoTipo::class, 'pagamentos_tipos_id');
    }

    public function entregador(){
        return $this->belongsTo(Pessoa::class, 'entregador_id');
    }
}