<?php

// 
// SELECT * FROM usuarios where (nome like 'Carlos%' or nome like 'Bruno%') AND 
//  (id = 3 or id=9)


require '../app/application.php';
use Fmk\Facades\Database\Builder;
use Fmk\Facades\Database\DB;
$logs = new DB('principal');
$drive = $logs->getDriver();
// $drive->delete('usuarios',(new Builder())->where('nome', 'like','bruno%'))->exec();

$sql = $drive->select('usuarios',['count(*) as quantidade'])->exec();
pre($sql->fetchAll(PDO::FETCH_ASSOC));
echo $drive->getSqlPrepare().'<hr>';



