<?php
require_once __DIR__."/../app/application.php";
use Fmk\Facades\Request;
echo Request::getInstance()->exec();