<?php
define('APPPATH', dirname(__DIR__, 2));
define('CONFIGPATH', APPPATH . '/config');
define('LIBPATH', APPPATH . '/libraries');

require CONFIGPATH . '/database.php';
require LIBPATH . '/database.php';
db_connect($db);

require __DIR__ . '/models/indexModel.php';

$list = get_list_products();
var_dump($list);