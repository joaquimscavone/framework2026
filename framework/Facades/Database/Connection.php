<?php
namespace Fmk\Facades\Database;
use PDO;
class Connection
{ 
    protected static $connections = [];

    public static function getConnection($dsn, $username = null, $password = null, $options = null): PDO
    {
        $key = $dsn.($username ?? '');
        if(!array_key_exists($key, static::$connections)){
            $pdo = new PDO($dsn,$username, $password, $options);
            if(config('app.degub',false)){
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }
            static::$connections[$key] = $pdo;
        }
        return static::$connections[$key];
    }

}

