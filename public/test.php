<?php



require '../app/application.php';
use Fmk\Facades\Database\DB;
$logs = new DB('logs')->exec("SELECT * FROM logs");
var_dump($logs->fetchAll(PDO::FETCH_ASSOC));