<?php

use Predis\Client;

require __DIR__ . '/../vendor/autoload.php';

class RedisCache {
    private $redis;

    public function __construct()
    {
        $this->redis = new Client();
    }
    public function set($key, $value, $tll = 600): void
    {
        $this->redis->setex($key, $tll, json_encode($value));
    }
    public function get($key): array
    {
      $cached = $this->redis->get($key);
      return $cached ? json_decode($cached, true) : null;
    }
    public function delete($key): void 
    {
        $this->redis->del($key);
    }
    public function has($key): bool
    {
        return $this->redis->exists($key);
    }
}