<?php 

return [
    

   'APPLICATION_NAME' => 'IFFramework',

   'APP_FOLDER' => 'app',

   'CONFIG_FOLDER' => 'configs', 

    'VIEWS_FOLDER' => 'views',

    'APPLICATION_PATH' => realpath(__DIR__."/../.."),

    'APP_PATH' => '$APPLICATION_PATH'.DIRECTORY_SEPARATOR.'$APP_FOLDER',

    'CONFIG_PATH' => '$APP_PATH'.DIRECTORY_SEPARATOR.'$CONFIG_FOLDER',

    'VIEWS_PATH' => '$APP_PATH'.DIRECTORY_SEPARATOR.'$VIEWS_FOLDER',

];