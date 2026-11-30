<?php

namespace Fmk\Rules;

use Fmk\Interfaces\Rule;

/**
 * Especifica que um valor de formulário é requerido pelo sistema.
 */
class Required implements Rule{
    public function passes($value):bool{
        return isset($value) && !empty(trim($value));
    }

    public function error($attribute):string{
        return "O campo $attribute é de preenchimento obrigatório.";
    }




}
