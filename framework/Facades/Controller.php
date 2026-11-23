<?php

namespace Fmk\Facades;

use Fmk\Traits\Middlewares;

class Controller
{
    use Middlewares;

    public function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}

