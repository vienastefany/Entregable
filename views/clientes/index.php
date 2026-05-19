<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Barbería</title>
    <link rel="stylesheet" href="assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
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

        <!-- Contenido principal -->
        <div class="content">
            <div class="header">
                <h1><i class="fas fa-users"></i> Gestión de Clientes</h1>
                <div class="user-info">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo $_SESSION['usuario_nombre']; ?></span>
                    <a href="?controller=auth&action=logout" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
                </div>
            </div>

            <!-- Mensajes -->
            <?php if(isset($_SESSION['mensaje'])): ?>
                <div class="alert alert-<?php echo $_SESSION['mensaje_tipo']; ?>">
                    <?php 
                        echo $_SESSION['mensaje'];
                        unset($_SESSION['mensaje']);
                        unset($_SESSION['mensaje_tipo']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-list"></i> Lista de Clientes</h2>
                    <a href="?controller=clientes&action=create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Cliente
                    </a>
                </div>

                <!-- Búsqueda -->
                <div class="search-box">
                    <form method="GET" style="display: flex; gap: 10px; width: 100%;">
                        <input type="hidden" name="controller" value="clientes">
                        <input type="text" name="buscar" placeholder="Buscar por nombre, teléfono o correo..." 
                               value="<?php echo $_GET['buscar'] ?? ''; ?>">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <?php if(isset($_GET['buscar']) && $_GET['buscar'] != ''): ?>
                            <a href="?controller=clientes" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Limpiar
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Tabla de clientes -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <th>Fecha Registro</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($clientes) > 0): ?>
                            <?php foreach($clientes as $cliente): ?>
                            <tr>
                                <td><?php echo $cliente['id_cliente']; ?></td>
                                <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                                <td><?php echo $cliente['telefono']; ?></td>
                                <td><?php echo $cliente['correo']; ?></td>
                                <td><?php echo $cliente['direccion'] ?? '-'; ?></td>
                                <td class="estado-<?php echo $cliente['estado']; ?>">
                                    <?php echo $cliente['estado'] == 'activo' ? '✅ Activo' : '❌ Inactivo'; ?>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($cliente['fecha_registro'])); ?></td>
                                <td>
                                    <a href="?controller=clientes&action=edit&id=<?php echo $cliente['id_cliente']; ?>" 
                                       class="btn btn-warning" style="padding: 5px 10px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="?controller=clientes&action=toggleEstado&id=<?php echo $cliente['id_cliente']; ?>" 
                                       class="btn btn-secondary" style="padding: 5px 10px;">
                                        <i class="fas <?php echo $cliente['estado'] == 'activo' ? 'fa-ban' : 'fa-check'; ?>"></i>
                                    </a>
                                    <a href="?controller=clientes&action=delete&id=<?php echo $cliente['id_cliente']; ?>" 
                                       class="btn btn-danger" style="padding: 5px 10px;"
                                       onclick="return confirm('¿Estás seguro de eliminar este cliente?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">No hay clientes registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>