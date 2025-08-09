<?php

namespace Core\interfaces;

interface loggable{
  public static function log($content,$type,$file);
}