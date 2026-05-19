<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Cliente - Barbería</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>✂️ VIENA<span>'S</span></h2>
            <ul>
                <li><a href="?controller=dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="?controller=clientes"><i class="fas fa-users"></i> Clientes</a></li>
                <li><a href="?controller=reservas"><i class="fas fa-calendar-alt"></i> Reservas</a></li>
                <li><a href="?controller=servicios"><i class="fas fa-cut"></i> Servicios</a></li>
                <li><a href="?controller=empleados"><i class="fas fa-user-tie"></i> Empleados</a></li>
                <li><a href="?controller=pagos"><i class="fas fa-money-bill"></i> Pagos</a></li>
                <li><a href="?controller=reportes"><i class="fas fa-chart-line"></i> Reportes</a></li>
                <li><a href="?controller=auth&action=logout"><i class="fas fa-sign-out-alt"></i> Cerrar Sesión</a></li>
            </ul>
        </div>

        <div class="content">
            <div class="header">
                <h1><i class="fas fa-user-edit"></i> Editar Cliente</h1>
                <div class="user-info">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo $_SESSION['usuario_nombre']; ?></span>
                    <a href="?controller=auth&action=logout" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-edit"></i> Datos del Cliente</h2>
                    <a href="?controller=clientes" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <form action="?controller=clientes&action=update&id=<?php echo $cliente['id_cliente']; ?>" method="POST">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Nombre completo:</label>
                        <input type="text" name="nombre" required value="<?php echo htmlspecialchars($cliente['nombre']); ?>">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-phone"></i> Teléfono:</label>
                        <input type="text" name="telefono" required value="<?php echo $cliente['telefono']; ?>">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-envelope"></i> Correo electrónico:</label>
                        <input type="email" name="correo" value="<?php echo $cliente['correo']; ?>">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Dirección:</label>
                        <textarea name="direccion" rows="3"><?php echo $cliente['direccion']; ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Actualizar Cliente
                        </button>
                        <a href="?controller=clientes" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>