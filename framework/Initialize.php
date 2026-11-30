<?php

namespace Fmk;

use Fmk\Facades\View;
use Fmk\Traits\Singleton;


class Initialize
{
    use Singleton;

    protected $default_constants_file =  'configs' . DIRECTORY_SEPARATOR . 'constants.php';

    protected $default_drivers_file = 'configs' . DIRECTORY_SEPARATOR . 'drivers.php';

    const CONFIG_FMK_PATH = 'configs';

    protected function __construct()
    {
        $constants = require __DIR__ . DIRECTORY_SEPARATOR . $this->default_constants_file;
        static::loadConstants($constants);
        $this->loadRoutes();
        $this->loadHelpers();
        $this->loadDrivers();
        if(defined('TEMPLATE_DEFAULT')){
            View::setTemplateDefault(constant('TEMPLATE_DEFAULT'));
        }
    }

    public static function run()
    {
      return static::getInstance();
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

    public function loadRoutes(){
        return $this->loadPHPFiles(constant('ROUTES_PATH'));
    }
    public function loadHelpers(){
        if(file_exists(constant('HELPERS_PATH'))){
            $this->loadPHPFiles(constant('HELPERS_PATH'));
        }
        return $this->loadPHPFiles(constant('FMK_HELPERS_PATH'));
    }

    public function loadPHPFiles($folder){
        $folder = rtrim($folder,"/");
        $files = glob($folder.DIRECTORY_SEPARATOR."*.php");
        foreach($files as $file){
            require_once $file;
        }
    }

    protected function loadDrivers(){
        defined('DATABASE_DRIVERS') || define('DATABASE_DRIVERS', require __DIR__ .DIRECTORY_SEPARATOR .$this->default_drivers_file);
    }

    public static function config($file_name){
        return require __DIR__ . DIRECTORY_SEPARATOR . self::CONFIG_FMK_PATH . DIRECTORY_SEPARATOR . $file_name.".php";
    }




}