<?php

use Core\JsonLogger;
use Core\SessionManager;

spl_autoload_register(function($class) {
    $base_dir = __DIR__ . '/';
    $classPath = str_replace('\\', '/', $class);
    $file = $base_dir . $classPath . '.php';
    if (file_exists($file) && is_readable($file)){
        require_once $file;
    }
});

set_error_handler(function($errno, $errstr, $errfile, $errline) {
    $message = "error: $errstr online: $errline, in file: $errfile";
    JsonLogger::log($message, 'error', 'errors');
    http_response_code(500);
    exit; 
});

set_exception_handler(function(Throwable $exception) {
  $message = "exception: " . $exception->getMessage() . "on line: " . $exception->getLine() . "in file:" . $exception->getFile();
  JsonLogger::log($message, 'exception', 'exceptions');
  http_response_code(500);
  exit;
});

function loadEnv($path)
{
   if (!file_exists($path)) return;

   $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

   foreach ($lines as $line){
      if (strpos(trim($line), '#') === 0) continue;

      [$key, $value] = explode('=', $line, 2);

      $key = trim($key);
      $value = trim($value);

      $value = trim($value, "\"'");

      if (!isset($_ENV[$key])){
        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
      }
   }
}

loadEnv(__DIR__ . '/.env');

SessionManager::getInstance();