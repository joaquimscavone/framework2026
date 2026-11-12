<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Pagamento extends Model{
    protected static array $columns = [
        'atendimentos_id',
        'pagamentos_tipos_id',
        'valor',
        'observacao',
    ];

    public function atendimento():Query{
        return $this->belongsTo(Atendimento::class, 'atendimentos_id');
    }

    public function pagamentoTipo():Query{
        return $this->belongsTo(PagamentoTipo::class, 'pagamentos_tipos_id');
    }




}