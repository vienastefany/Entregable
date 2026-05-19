<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas - Barbería</title>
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
                <h1><i class="fas fa-calendar-alt"></i> Gestión de Reservas</h1>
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
                    <h2><i class="fas fa-list"></i> Lista de Reservas</h2>
                    <a href="?controller=reservas&action=create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Nueva Reserva
                    </a>
                </div>

                <!-- Filtros -->
                <div class="search-box">
                    <form method="GET" style="display: flex; gap: 10px; width: 100%; flex-wrap: wrap;">
                        <input type="hidden" name="controller" value="reservas">
                        <input type="date" name="fecha" value="<?php echo $_GET['fecha'] ?? date('Y-m-d'); ?>">
                        <select name="estado">
                            <option value="">Todos los estados</option>
                            <option value="pendiente" <?php echo ($_GET['estado'] ?? '') == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                            <option value="confirmado" <?php echo ($_GET['estado'] ?? '') == 'confirmado' ? 'selected' : ''; ?>>Confirmado</option>
                            <option value="atendido" <?php echo ($_GET['estado'] ?? '') == 'atendido' ? 'selected' : ''; ?>>Atendido</option>
                            <option value="cancelado" <?php echo ($_GET['estado'] ?? '') == 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                        </select>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filtrar
                        </button>
                        <a href="?controller=reservas" class="btn btn-secondary">
                            <i class="fas fa-sync-alt"></i> Limpiar
                        </a>
                    </form>
                </div>

                <!-- Tabla de reservas -->
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Servicio</th>
                            <th>Empleado</th>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(count($reservas) > 0): ?>
                            <?php foreach($reservas as $reserva): ?>
                            <tr>
                                <td><?php echo $reserva['id_reserva']; ?></td>
                                <td><?php echo htmlspecialchars($reserva['cliente_nombre']); ?></td>
                                <td><?php echo $reserva['servicio_nombre']; ?></td>
                                <td><?php echo $reserva['empleado_nombre'] ?? 'No asignado'; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($reserva['fecha'])); ?></td>
                                <td><?php echo substr($reserva['hora'], 0, 5); ?></td>
                                <td class="estado-<?php echo $reserva['estado']; ?>">
                                    <?php
                                    $estados = [
                                        'pendiente' => '⏳ Pendiente',
                                        'confirmado' => '✅ Confirmado',
                                        'atendido' => '✔️ Atendido',
                                        'cancelado' => '❌ Cancelado'
                                    ];
                                    echo $estados[$reserva['estado']];
                                    ?>
                                </td>
                                <td>
                                    <a href="?controller=reservas&action=edit&id=<?php echo $reserva['id_reserva']; ?>" 
                                       class="btn btn-warning" style="padding: 5px 10px;">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="showStatusModal(<?php echo $reserva['id_reserva']; ?>, '<?php echo $reserva['estado']; ?>')" 
                                            class="btn btn-primary" style="padding: 5px 10px;">
                                        <i class="fas fa-exchange-alt"></i>
                                    </button>
                                    <a href="?controller=reservas&action=delete&id=<?php echo $reserva['id_reserva']; ?>" 
                                       class="btn btn-danger" style="padding: 5px 10px;"
                                       onclick="return confirm('¿Estás seguro de eliminar esta reserva?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">No hay reservas para mostrar</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal para cambiar estado -->
    <div id="statusModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
        <div style="background: white; padding: 30px; border-radius: 10px; width: 400px;">
            <h3>Cambiar Estado de Reserva</h3>
            <form id="statusForm" method="POST">
                <div class="form-group">
                    <label>Nuevo Estado:</label>
                    <select name="estado" class="form-control" required>
                        <option value="pendiente">Pendiente</option>
                        <option value="confirmado">Confirmado</option>
                        <option value="atendido">Atendido</option>
                        <option value="cancelado">Cancelado</option>
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showStatusModal(id, estadoActual) {
            const modal = document.getElementById('statusModal');
            const form = document.getElementById('statusForm');
            form.action = '?controller=reservas&action=changeStatus&id=' + id;
            modal.style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('statusModal').style.display = 'none';
        }
    </script>
</body>
</html>