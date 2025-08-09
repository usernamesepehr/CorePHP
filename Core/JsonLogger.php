<?php 

namespace Core;

use Core\interfaces\loggable;

class JsonLogger implements loggable{
   protected static string $base_dir = __DIR__ . '/../logs';

   public static function log($content,$type,$file)
   {
       $timestamp = date('Y-m-d H-i-s');
       
       $data = [
          'id' => bin2hex(random_bytes(3)),
          'time' => $timestamp,
          'content' => $content,
          'type' => $type, 
          'uri' => $_SERVER['REQUEST_URI'] ?? ''
       ];

       $dir = self::$base_dir . "/{$file}" . '.json';


       $log = [];

       if(file_exists($dir)){
        $log = json_decode(file_get_contents($dir), true) ?? [];
       }

       $log[] = $data;

       file_put_contents($dir, json_encode($log, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
   }
}