<?php

class App {
    protected $controller = 'HomeController';
    protected $action = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->parseUrl();

        if (isset($url[0]) && $url[0] !== '') {
            $candidateController = ucfirst($url[0]) . 'Controller';
            if (file_exists("../app/controllers/$candidateController.php")) {
                $this->controller = $candidateController;
                unset($url[0]);
            }
        }

        require_once "../app/controllers/$this->controller.php";
        $this->controller = new $this->controller;

        $url = array_values($url ?? []);

        if (isset($url[0]) && method_exists($this->controller, $url[0])) {
            $this->action = $url[0];
            unset($url[0]);
        }

        $this->params = array_values($url ?? []);
        call_user_func_array([$this->controller, $this->action], $this->params);
    }

    private function parseUrl() {
        if (isset($_GET['url'])) {
            $url = trim(filter_var($_GET['url'], FILTER_SANITIZE_URL), '/');
            $segments = $url === '' ? [] : explode('/', $url);

            // Ignore project base path when app is served under /project-name
            $projectFolder = basename(dirname(__DIR__));
            if (!empty($segments) && $segments[0] === $projectFolder) {
                array_shift($segments);
            }

            return $segments;
        }

        return [];
    }
}
