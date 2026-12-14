<?php
class Router {
    private array $routes = ['GET' => [], 'POST' => []];
    public function get($p, $h)  { $this->routes['GET'][$p] = $h; }
    public function post($p, $h) { $this->routes['POST'][$p] = $h; }
    public function dispatch() {
        $r = $_GET['r'] ?? 'home';
        $m = $_SERVER['REQUEST_METHOD'];
        if (isset($this->routes[$m][$r])) call_user_func($this->routes[$m][$r]);
        elseif (isset($this->routes['GET'][$r])) call_user_func($this->routes['GET'][$r]);
        else { http_response_code(404); include __DIR__.'/../../views/404.php'; }
    }
}