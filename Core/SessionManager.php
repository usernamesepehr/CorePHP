<?php

namespace Core;

class SessionManager{
    protected static ?SessionManager $instance = null;

    public function __construct()
    {
        if(session_status() === PHP_SESSION_NONE){
            session_start();
        }
    }

    public static function getInstance(): SessionManager
    {
        if(self::$instance === null){
            self::$instance = new SessionManager();

            return self::$instance;
        }
    }

    public function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public function get(string $key, $defualt = null): mixed
    {
       return $_SESSION[$key] ?? $defualt;
    }

    public function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public function destroy(): void
    {
        $_SESSION = [];
        if(session_status() === PHP_SESSION_ACTIVE){
            session_destroy();
        }
    }
    
    public function getAll(): mixed
    {
        return $_SESSION;
    }
}