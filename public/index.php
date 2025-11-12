<?php

require_once __DIR__ . '/../vendor/autoload.php';
if (!defined('__BASE__')) {
    define('__BASE__', realpath(__DIR__));
}


$router = new Bramus\Router\Router();

foreach (glob(__DIR__ ."/../src/router/*.router.php") as $routerfile){
 include_once $routerfile;
}

$router->run();

