<?php
namespace App\Core;
final class Router {
    private array $routes = ['GET'=>[], 'POST'=>[]];

    public function get(string $path, callable|array $handler): void { $this->add('GET',$path,$handler); }
    public function post(string $path, callable|array $handler): void { $this->add('POST',$path,$handler); }

    private function add(string $method, string $path, callable|array $handler): void {
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $path);
        $this->routes[$method][] = ['pattern' => "#^$regex$#", 'handler' => $handler];
    }

    public function dispatch(string $method, string $uri): string {
        foreach ($this->routes[$method] ?? [] as $route) {
            if (preg_match($route['pattern'], $uri, $m)) {
                $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
                return $this->call($route['handler'], $params);
            }
        }
        http_response_code(404);
        return 'Not Found';
    }

    private function call($handler, array $params): string {
        if (is_array($handler)) {
            [$class, $method] = $handler;
            $obj = new $class;
            if (!empty($params)) return (string)$obj->$method($params);
            return (string)$obj->$method();
        }
        if (!empty($params)) return (string)$handler($params);
        return (string)$handler();
    }
}
