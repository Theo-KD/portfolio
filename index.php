<?php

$requestUri = $_SERVER['REQUEST_URI'];
$filePath = __DIR__ . $requestUri;

if (file_exists($filePath) && !is_dir($filePath)) {
    return readfile($filePath);
}

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/'
    ];

    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

require_once __DIR__ . '/../config/routes.php';

$page = $_GET['page'] ?? 'home';

if (isset($routes[$page])) {
    $controllerName = $routes[$page];
    $controller = new $controllerName();
    $controller->index();
} else {
    http_response_code(404);
    echo "Page non trouvée";
}
