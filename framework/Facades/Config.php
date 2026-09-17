<?php

namespace Fmk\Facades;

use Fmk\Traits\Singleton;

class Config
{
    use Singleton;

    private $configs = [];

    public static function get($name)
    {
        $instance = static::getInstance();
        $parametros = explode('.', $name);
        $file = array_shift($parametros);
        $configs = $instance->getFile($file);
        if ($configs && count($parametros)) {
            return $instance->filter($configs, $parametros);
        }
        return $configs;
    }

    private function getFile($file_name)
    {
        if (!array_key_exists($file_name, $this->configs)) {
            $config_file = constant('CONFIG_PATH') . DIRECTORY_SEPARATOR . $file_name . '.php';
            if (file_exists($config_file)) {
                $configs = require $config_file;
            }
            $this->configs[$file_name] = $configs ?? null;
        }
        return $this->configs[$file_name];
    }

    private function filter($configs, $parameters)
    {
        foreach ($parameters as $filter) {
            if (!array_key_exists($filter, $configs)) {
                return null;
            }
            $configs = $configs[$filter];
        }
        return $configs;
    }
}