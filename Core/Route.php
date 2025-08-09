<?php

namespace Core;

class Route {
    private static $routes = [];

    public static function add(string $methods, string $uri,$action, $middleware = []): void
    {
        $methods = is_array($methods) ? $methods : [$methods];
        self::$routes[] = ['methods' => $methods, 'uri' => $uri, 'action' => $action, 'middleware' => $middleware];
    }

    public static function get(string $uri, $action, $middleware = []): void
    {
        self::add('get',$uri,$action, $middleware);
    }
    
    public static function post(string $uri, $action, $middleware = []): void
    {
        self::add('post',$uri,$action, $middleware);
    }

    public static function put(string $uri, $action, $middleware = []): void
    {
        self::add('put',$uri,$action, $middleware);
    }

    public static function delete(string $uri, $action, $middleware = []): void
    {
        self::add('delete',$uri,$action, $middleware);
    }

    public static function routes():array
    {
        return self::$routes;
    }
}