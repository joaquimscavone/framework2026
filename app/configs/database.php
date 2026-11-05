<?php

return [

    'principal' => [
        'host' => 'db',
        'dbname' => 'restaurante',
        'password' => 'aula123',
        'username' => 'aluno',
        'driver' => 'mysql',
    ],
    'logs' => [
        'filename' => 'logs.sqlite',
        'driver' => 'sqlite',
    ],
    'connection_default' => 'principal'
];