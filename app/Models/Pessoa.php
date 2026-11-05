<?php
namespace App\Models;

use Fmk\Facades\Database\Query;
use Fmk\Facades\Model;

class Pessoa extends Model
{
    public function usuario():Query{
        return $this->hasOne(Usuario::class, 'pessoas_id');
    }
}


