<?php

namespace Fmk\Facades;

use Fmk\Traits\Singleton;

class CSRF
{

    use Singleton;

    protected $token;
    const TOKEN_KEY = 'csrf_token';
    public function __construct()
    {
        $session = Session::getInstance();
        if (is_null($session->{CSRF::TOKEN_KEY})) {
            $this->token = bin2hex(random_bytes(32));
            $session->set(self::TOKEN_KEY, $this->token);
        }
    }

    public function getToken()
    {
        return $this->token;
    }

    public function validateToken($token){
        return hash_equals($this->token, $token);
    }

}