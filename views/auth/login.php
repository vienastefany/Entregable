<!DOCTYPE html>
<html lang="es">
<head>
    <?php $scriptPath = trim($_SERVER['SCRIPT_NAME'], '/'); $parts = explode('/', $scriptPath); $basePath = '/' . ($parts[0] ?? ''); ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Barbería</title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>/assets/css/LogReg.css">
</head>
<body>
    <div class="login-container">
        <h1>📋 Barbería Dashboard</h1>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php elseif(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($_GET['success']); ?>
            </div>
        <?php endif; ?>
        
        <form action="?controller=auth&action=login" method="POST">
                <label>Email:</label>
                <input type="email" name="correo" required>
            </div>
            
            <div class="form-group">
                <label>Contraseña:</label>
                <input type="password" name="password" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-submit">Iniciar Sesión</button>
                <a href="?controller=auth&action=showRegister">¿No tienes cuenta? Regístrate</a>
            </div>
        </form>
    </div>
</body>
</html>