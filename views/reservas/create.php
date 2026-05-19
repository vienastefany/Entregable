<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nueva Reserva - Barbería</title>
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
                <h1><i class="fas fa-plus-circle"></i> Nueva Reserva</h1>
                <div class="user-info">
                    <span class="user-name"><i class="fas fa-user"></i> <?php echo $_SESSION['usuario_nombre']; ?></span>
                    <a href="?controller=auth&action=logout" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Salir</a>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2><i class="fas fa-calendar-plus"></i> Datos de la Reserva</h2>
                    <a href="?controller=reservas" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <form action="?controller=reservas&action=store" method="POST" id="reservaForm">
                    <div class="form-group">
                        <label><i class="fas fa-user"></i> Cliente:</label>
                        <select name="id_cliente" required>
                            <option value="">Seleccione un cliente</option>
                            <?php foreach($clientes as $cliente): ?>
                                <option value="<?php echo $cliente['id_cliente']; ?>">
                                    <?php echo htmlspecialchars($cliente['nombre']); ?> - <?php echo $cliente['telefono']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-cut"></i> Servicio:</label>
                        <select name="id_servicio" id="servicio" required onchange="actualizarPrecio()">
                            <option value="">Seleccione un servicio</option>
                            <?php foreach($servicios as $servicio): ?>
                                <option value="<?php echo $servicio['id_servicio']; ?>" data-precio="<?php echo $servicio['precio']; ?>">
                                    <?php echo $servicio['nombre']; ?> - S/ <?php echo number_format($servicio['precio'], 2); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-user-tie"></i> Empleado:</label>
                        <select name="id_empleado" required>
                            <option value="">Seleccione un empleado</option>
                            <?php foreach($empleados as $empleado): ?>
                                <option value="<?php echo $empleado['id_empleado']; ?>">
                                    <?php echo $empleado['nombre']; ?> (<?php echo $empleado['rol']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-calendar-day"></i> Fecha:</label>
                        <input type="date" name="fecha" id="fecha" required min="<?php echo date('Y-m-d'); ?>">
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-clock"></i> Hora:</label>
                        <select name="hora" required>
                            <option value="">Seleccione una hora</option>
                            <option value="09:00:00">09:00 AM</option>
                            <option value="10:00:00">10:00 AM</option>
                            <option value="11:00:00">11:00 AM</option>
                            <option value="12:00:00">12:00 PM</option>
                            <option value="13:00:00">01:00 PM</option>
                            <option value="14:00:00">02:00 PM</option>
                            <option value="15:00:00">03:00 PM</option>
                            <option value="16:00:00">04:00 PM</option>
                            <option value="17:00:00">05:00 PM</option>
                            <option value="18:00:00">06:00 PM</option>
                            <option value="19:00:00">07:00 PM</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label><i class="fas fa-money-bill"></i> Precio del Servicio:</label>
                        <input type="text" id="precio_mostrar" readonly style="background: #f0f0f0; font-weight: bold;">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Guardar Reserva
                        </button>
                        <a href="?controller=reservas" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function actualizarPrecio() {
            const select = document.getElementById('servicio');
            const selectedOption = select.options[select.selectedIndex];
            const precio = selectedOption.getAttribute('data-precio');
            const precioInput = document.getElementById('precio_mostrar');
            
            if(precio) {
                precioInput.value = 'S/ ' + parseFloat(precio).toFixed(2);
            } else {
                precioInput.value = '';
            }
        }
    </script>
</body>
</html>