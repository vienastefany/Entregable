<?php
// test_simple.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "=== TEST SIMPLE ===<br><br>";

// Configurar autoload incluyendo config
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/models/',
        __DIR__ . '/controllers/',
        __DIR__ . '/config/',     // ← Importante: incluir config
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

// Probar Database primero
echo "<strong>1. Probando Database:</strong><br>";
if(class_exists('Database')) {
    echo "✓ Clase Database existe<br>";
    $db = new Database();
    $conn = $db->getConnection();
    if($conn) {
        echo "✓ Conexión a BD exitosa<br>";
    }
} else {
    echo "✗ Clase Database NO existe<br>";
}

// Probar AuthController
echo "<br><strong>2. Probando AuthController:</strong><br>";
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

// Probar consulta a usuarios
echo "<br><strong>3. Probando consulta a usuarios:</strong><br>";
try {
    $db = new Database();
    $conn = $db->getConnection();
    $sql = "SELECT * FROM usuarios";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $count = $stmt->rowCount();
    echo "✓ Tabla usuarios tiene $count registros<br>";
    
    if($count > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        echo "✓ Usuario de prueba: " . $user['correo'] . "<br>";
    }
} catch(Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "<br>";
}

echo "<br><strong>4. URL para probar:</strong><br>";
echo "<a href='index.php?controller=auth&action=showLogin'>Haz clic aquí para probar el login</a><br>";
echo "<a href='index.php?controller=dashboard'>Dashboard (debe redirigir a login)</a>";
?>