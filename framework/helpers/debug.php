<?php

if (!function_exists('pre')) {
    function pre($data, $die = false)
    {
        if (!defined('pre')) {
            echo '<pre>';
            define('pre', true);
        }
        var_dump($data);
        if ($die) {
            die();
        }


    }
}