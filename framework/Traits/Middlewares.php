<?php

namespace Fmk\Traits;

use Fmk\Facades\Config;

trait Middlewares
{
    protected $middlewares = [
        \Fmk\Middlewares\CSRFMiddleware::class,
        \Fmk\Middlewares\DuplicateRequestGuardMiddleware::class
    ];

    public function middleware($middleware)
    {
        $middleware = (is_array($middleware)) ? $middleware : func_get_args();
        if (!in_array($middleware, $this->middlewares)) {
            $this->middlewares = array_merge($this->middlewares, $middleware);
        }
        return $this;
    }

    public function getMiddlewares()
    {
        return $this->middlewares;
    }

    public function checkMiddlewares(): bool
    {
        return $this->execMiddlewares(function () {
            return false;
        });
    }

    public function execMiddlewares(callable|null $handle = null)
    {
        foreach ($this->swapMiddlewares() as $middleware) {
            $instance = new $middleware();
            if (!$instance->check()) {
                return (is_callable($handle)) ? $handle() : $instance->handle();
            }
        }
        return true;
    }

    protected function swapMiddlewares()
    {
        $middlewares = [];
        foreach ($this->middlewares as $middleware) {
            if (!class_exists($middleware)) {
                $middleware = Config::get('middelwares.' . $middleware);
            }
            $middlewares[] = $middleware;
        }
        return array_unique($middlewares);
    }

}