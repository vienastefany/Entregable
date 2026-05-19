<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// AUTOCARGA DE CLASES
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/models/',
        __DIR__ . '/controllers/',
        __DIR__ . '/config/',
    ];
    
    foreach($paths as $path) {
        $file = $path . $class . '.php';
        if(file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// INICIAR SESIÓN
session_start();

// ROUTER
$controller = $_GET['controller'] ?? 'auth';
$action = $_GET['action'] ?? null;

// Si no hay acción específica, asignar según el controlador
if($action === null) {
    // Para auth: mostrar login, para otros: mostrar index
    $action = ($controller === 'auth') ? 'showLogin' : 'index';
}

// RUTAS PÚBLICAS
$public_routes = ['auth', 'home'];

// VERIFICAR LOGIN
if(!isset($_SESSION['usuario_id']) && !in_array($controller, $public_routes)) {
    header('Location: ?controller=auth&action=showLogin');
    exit();
}

// MAPEO
$routes = [
    'auth' => 'AuthController',
    'dashboard' => 'DashboardController',
    'home' => 'HomeController',
    'clientes' => 'ClienteController',
    'reservas' => 'ReservaController',
    'servicios' => 'ServicioController',
    'empleados' => 'EmpleadoController',
    'pagos' => 'PagoController',
    'reportes' => 'ReporteController'
];

// VALIDAR RUTA
if(isset($routes[$controller])) {
    $controllerClass = $routes[$controller];
    
    if(class_exists($controllerClass)) {
        $controllerObj = new $controllerClass();
        
        if(method_exists($controllerObj, $action)) {
            $controllerObj->$action();
        } else {
            die("Método '$action' no encontrado en $controllerClass. Métodos disponibles: " . implode(', ', get_class_methods($controllerObj)));
        }
    } else {
        die("Clase '$controllerClass' no existe");
    }
} else {
    die("Ruta inválida: $controller");
}
?>