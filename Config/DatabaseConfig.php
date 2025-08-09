<?php

namespace Config;

use Core\ORM;

class DatabaseConfig {
    public static function init():void
    {
        ORM::configure("mysql:host={$_ENV['DB_HOST']};dbname={$_ENV['DB_NAME']}");
        ORM::configure('username', $_ENV['DB_USERNAME']);
        ORM::configure('password', $_ENV['DB_PASSWORD']);
    }
}