<?php

use APP\Config\Router;
// use APP\Config\RouterIntermedaire;
require_once __DIR__."/vendor/autoload.php";
$uri = $_SERVER['REQUEST_URI'];
// var_dump($uri);
// RouterIntermedaire::router($uri);
if(session_status()===PHP_SESSION_NONE){
      session_start();
  }
$router = new Router();
$router->resolve($uri);