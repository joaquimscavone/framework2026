<?php

namespace Fmk;


class Initialize
{
    protected function __construct()
    {
    }

    public static function run()
    {
        $constants = require __DIR__ . DIRECTORY_SEPARATOR . 'configs' . DIRECTORY_SEPARATOR . 'constants.php';
        static::loadConstants($constants);
    }


    public static function loadConstants(array $constants)
    {

        foreach ($constants as $chave => &$value) {
            if (!defined($chave)) {
                $exp = '(\$[a-zA-Z0-9_]{1,})';
                if (preg_match_all($exp, $value, $correspondencias)) {
                    $correspondencias = $correspondencias[0];
                    foreach ($correspondencias as $item) {
                        $sem_cifrao = str_replace('$', '', $item);
                        $value = str_replace($item, constant($sem_cifrao), $value);
                    }
                }
                define($chave, $value);
            }
        }
        return $constants;
    }


}