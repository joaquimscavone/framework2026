<?php

return [


    'APPLICATION_NAME' => 'IFFramework',

    'APP_FOLDER' => 'app',

    'CONFIG_FOLDER' => 'configs',

    'ROUTES_FOLDER' => 'routes',

    'HELPERS_FOLDER' => 'helpers',

    'APPLICATION_PATH' => realpath(__DIR__ . "/../.."),

    'APP_PATH' => '$APPLICATION_PATH' . DIRECTORY_SEPARATOR . '$APP_FOLDER',

    'CONFIG_PATH' => '$APP_PATH' . DIRECTORY_SEPARATOR . '$CONFIG_FOLDER',



    'ROUTES_PATH' => '$APP_PATH' . DIRECTORY_SEPARATOR . '$ROUTES_FOLDER',

    'HELPERS_PATH' => '$APP_PATH' . DIRECTORY_SEPARATOR . '$HELPERS_FOLDER',

    'FMK_FOLDER' => 'framework',

    'FMK_PATH' => '$APPLICATION_PATH' . DIRECTORY_SEPARATOR . '$FMK_FOLDER',

    'FMK_HELPERS_PATH' => '$FMK_PATH' . DIRECTORY_SEPARATOR . 'helpers',

    'FMK_CONFIGS_PATH' => '$FMK_PATH' . DIRECTORY_SEPARATOR . 'configs',

    //  constants das views

    'VIEWS_FOLDER' => 'views',

    'VIEWS_PATH' => '$APP_PATH' . DIRECTORY_SEPARATOR . '$VIEWS_FOLDER',

    'TEMPLATES_FOLDER' => 'templates',

    'TEMPLATES_PATH' => '$VIEWS_PATH'.DIRECTORY_SEPARATOR.'$TEMPLATES_FOLDER',

    'VIEWS_EXT' => 'view.php',

    'TEMPLATES_EXT' => 'template.php',

    'STORAGE_FOLDER' => 'storage',

    'DATABASE_PATH' => '$APPLICATION_PATH'.DIRECTORY_SEPARATOR.'database',

    'STORAGE_PATH' => '$DATABASE_PATH'.DIRECTORY_SEPARATOR.'$STORAGE_FOLDER',
];