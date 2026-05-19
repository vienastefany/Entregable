<?php
// test.php
echo "=== TEST DE AUTOLOAD ===<br><br>";

// Probar autoload
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/models/',
        __DIR__ . '/controllers/',
    ];
    
    foreach($paths as $path) {
        $file = $path . $class . '.php';
        if(file_exists($file)) {
            echo "Cargando: $file<br>";
            require_once $file;
            return;
        }
    }
    echo "No se encontró: $class<br>";
});

// Probar AuthController
echo "<br>Probando AuthController:<br>";
if(class_exists('AuthController')) {
    echo "✓ Clase AuthController existe<br>";
    $auth = new AuthController();
    echo "✓ Objeto creado<br>";
    echo "Métodos disponibles: " . implode(', ', get_class_methods($auth)) . "<br>";
    
    if(method_exists($auth, 'showLogin')) {
        echo "✓ Método showLogin existe<br>";
    } else {
        echo "✗ Método showLogin NO existe<br>";
    }
} else {
    echo "✗ Clase AuthController NO existe<br>";
}

// Probar conexión a BD
echo "<br>Probando conexión a BD:<br>";
$db = new Database();
$conn = $db->getConnection();
if($conn) {
    echo "✓ Conexión exitosa a la BD<br>";
    
    // Probar consulta
    $sql = "SELECT * FROM usuarios";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    echo "✓ Tabla usuarios tiene " . $stmt->rowCount() . " registros<br>";
}
?>