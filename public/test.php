<?php

require '../app/application.php';
echo '<pre>';
//tudo que tem dentro do app
var_dump(config('app'));

var_dump(config('app.APPLICATION_NAME'));

//array
var_dump(config('app.colors'));
//cor
var_dump(config('app.colors.background.0'));


//criar um facade que consegue fazer isso via classe;



