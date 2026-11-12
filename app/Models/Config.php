<?php

namespace App\Models;

use Fmk\Facades\Model;

class Config extends Model{
    protected static array $columns = 
    [
        'name',
        'value',
    ];
}