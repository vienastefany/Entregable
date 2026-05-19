<!DOCTYPE html>
<html lang="es">
<head>
    <?php 
    $scriptPath = trim($_SERVER['SCRIPT_NAME'], '/'); 
    $parts = explode('/', $scriptPath); 
    $basePath = '/' . ($parts[0] ?? ''); 
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Barbería</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>/assets/css/LogReg.css">
</head>
<body>
    <div class="login-container">
        <h1>📋 Registro de Usuario</h1>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        
        <form action="?controller=auth&action=register" method="POST">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="username" required>
            </div>
            
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-submit">Registrarse</button>
                <a href="?controller=auth&action=showLogin">¿Ya tienes cuenta? Inicia Sesión</a>
            </div>
        </form>
    </div>
</body>
</html>