<?php

namespace Fmk\Interfaces;

interface Auth {
    public static function login(string $email, string $password);

    public function logout();


}