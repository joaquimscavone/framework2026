<?php

namespace Fmk\Rules;

use Fmk\Interfaces\Rule;

class MinLength implements Rule
{
    protected int $length;

    public function __construct($length){
        $this->length = $length;
    }

    public function passes($value): bool
    {
        return strlen($value)>=$this->length;
    }

    public function error($attribute):string{
        return "O campo $attribute deve ter no mínimo {$this->length} caracteres.";
    }

}