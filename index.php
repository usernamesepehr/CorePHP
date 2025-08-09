<?php

use Config\DatabaseConfig;
use Core\JWT;
use Core\ORM;
use Core\Request;
use Core\Route;
use Core\Router;

require_once __DIR__ . '/autoload.php';

require_once __DIR__ . '/Routes/api.php';

DatabaseConfig::init();

$router = new Router();

$router->run();

