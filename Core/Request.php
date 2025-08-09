<?php 

namespace Core;

class Request {
    private $params;
    private $ip;
    private $uri;
    private $method;
    public function __construct()
    {
        $this->params = $_REQUEST;  # params
        // $this->ip = $_SERVER['REMOTE_ADDR'];
        $this->uri = strtok($_SERVER['REQUEST_URI'],'?'); 
        $this->method = strtolower($_SERVER['REQUEST_METHOD']);
    }
    public function params(): array
    {
        return $this->params;
    }
    public function ip(): string
    {
        return $this->ip;
    }
    public function uri(): string
    {
        return $this->uri;
    }
    public function method(): string
    {
        return $this->method;
    }
    public function input($key): mixed
    {
        return $this->params[$key] ?? null;
    }
    public function has($key): bool
    {
        return isset($this->params[$key]);
    }
}