<?php

namespace Fmk\Interfaces;

interface Middleware
{
    
    /**
     *verifica se o middleware deve ser aplicado.
     *
     * @return bool
     */
    public function check():bool;

    /**
     * O que o middleware deve fazer se o check retornar false;
     * @return void
     */
    public function handle();
}