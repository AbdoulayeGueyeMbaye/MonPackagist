<?php

namespace App\Core;

class Rooter {

private array $rooter = [];

    public function get(string $uri, callable|array $action) : void {
        $this->rooter['GET'][$uri] = $action;
    }

    public function post(string $uri, callable|array $action) : void {
        $this->rooter['POST'][$uri] = $action;
    }

    public function dispatch() {
        $methode = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        $uri = rtrim($uri, '/') ?: '/';

        if(!isset($this->rooter[$methode][$uri])) {
            error_log(404);
            echo "Page Not Found!";
            return;
        }

        $action = $this->rooter[$methode][$uri];

        if(is_array($action)) {
            [$controller, $contrllerMethode] = $action;
            $controllerInsctance = new $controller();
            $controllerInsctance->$contrllerMethode();
            return;
        }

        if(is_callable($action)) {
            call_user_func($action);
        }
    }
}

?>

 