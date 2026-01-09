<?php
require_once 'config/config.php';

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

$routes = [
    'home' => ['controller' => 'HomeController', 'action' => 'index'],
    'prenota' => ['controller' => 'PrenotazioneController', 'action' => 'prenota'],
    'verifica' => ['controller' => 'PrenotazioneController', 'action' => 'verifica'],
    'login' => ['controller' => 'AuthController', 'action' => 'login'],
    'logout' => ['controller' => 'AuthController', 'action' => 'logout'],
    'dashboard' => ['controller' => 'DashboardController', 'action' => 'index'],
    'azione' => ['controller' => 'DashboardController', 'action' => 'azione'],
];

if (!isset($routes[$page])) {
    $page = 'home';
}

$route = $routes[$page];
$controllerName = $route['controller'];
$actionName = $route['action'];

$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    
    $controller = new $controllerName();
    
    if (method_exists($controller, $actionName)) {
        $controller->$actionName();
    } else {
        die("Azione non trovata: $actionName");
    }
} else {
    die("Controller non trovato: $controllerName");
}
?>