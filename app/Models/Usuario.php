<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Usuario extends Model
{
    public function pessoa():Query{
        return $this->belongsTo(Pessoa::class, 'pessoas_id');
    }


    public function isActive(){
        return boolval($this->ativo);
    }
}


