<?php

namespace Fmk\Facades;

class FlashMessage{
    private static function message($type,$message,$title){
        Session::flashMessage($message,$type,$title);
    }

    public static function success($message,$title=null){
        static::message('success',$message,$title ?? 'Sucesso!');
    }
    public static function error($message,$title=null){
        static::message('error',$message,$title ?? 'Erro!');
    }
    public static function warning($message,$title=null){
        static::message('warning',$message,$title ?? 'Alerta!');
    }
    public static function info($message,$title=null){
        static::message('info',$message,$title ?? 'Informação');
    }
}