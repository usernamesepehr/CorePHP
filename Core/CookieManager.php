<?php 

namespace Core;

class CookieManager{
    public static function set(string $name, string $value, int $expire = 3600, string $path = "/", string $domain = "", bool $secure = false, $http_only = true): void
    {
        setcookie($name, $value, $expire > 0 ? time() + $expire : 0, $path, $domain, $http_only);
        $_COOKIE[$name] = $value;
    }
    public static function get(string $name, $defualt = null): mixed
    {
        return $_COOKIE[$name] ?? $defualt;
    }
    public static function delete(string $name, string $path = "/"): void
    {
        setcookie($name, '', time() - 3600, $path);
        unset($_COOKIE[$name]);
    }
    public static function exists($name): bool
    {
        return isset($_COOKIE[$name]);
    }
}