<?php

namespace Core;
use Core\Request;

class Router {
    private $request;
    private $routes;
    private $current;
    const BASE_CONTROLLER = '\App\Controllers\\'; 
    const BASE_Middleware = '\App\Middlewares\\'; 
    public function __construct()
    {
        $this->request = new Request();
        $this->routes = Route::routes();
        $this->current = $this->findRoute($this->request) ?? null;
        $this->run_route_middleware();
    }

    private function run_route_middleware()
    {
       $middleware = $this->current['middleware'];
       foreach($middleware as $middleware_parts){
            $middleware_class = explode(':', $middleware_parts, 2);
            $middleware_path = self::BASE_Middleware . $middleware_class[0];
            $middleware_obj = new  $middleware_path;
            $middleware_obj->handle($middleware_class[1]);
       }
    }

    public function findRoute(Request $request)
    {
       foreach ($this->routes as $route){
         if($request->uri() == $route["uri"]){
            if(in_array($request->method(), $route["methods"])){
                return $route;
            }else {
                http_response_code(405);
                exit;
            }
           
         }
      } 
       return null;
    }

    public function run()
    {
        if(is_null($this->current)){
            http_response_code(404);
            exit;
        }

        $this->dispatch($this->current);
    }

    private function dispatch($route)
    {
        $action = $route["action"];


        if(is_callable($action)){
            $action();
            // call_user_func($action);
        }

        if(is_string($action)){
            $action = explode('@', $action);
        }

        if(is_array($action)){
            $class = self::BASE_CONTROLLER . $action[0];
            $method = $action[1];
            $controller = new $class();
            $controller->{$method}();
        }
    }
}