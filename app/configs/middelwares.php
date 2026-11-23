<?php


return [
 'auth' => \App\Middlewares\AutenticateMiddleware::class,
 'noauth' => \App\Middlewares\NoAutenticateMiddleware::class
];