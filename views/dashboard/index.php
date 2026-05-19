<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Barbería</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        
        .container {
            display: flex;
        }
        
        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            height: 100vh;
            position: fixed;
        }
        
        .sidebar h2 {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }
        
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        
        .sidebar ul li {
            padding: 15px 20px;
            border-bottom: 1px solid #34495e;
        }
        
        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
        }
        
        .sidebar ul li:hover {
            background: #34495e;
        }
        
        .content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .dashboard-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .card h3 {
            color: #666;
            margin-bottom: 10px;
        }
        
        .card .number {
            font-size: 2.5em;
            font-weight: bold;
            color: #3498db;
        }
        
        .btn-logout {
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        
        .welcome {
            font-size: 16px;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <h2>✂️ Barbería</h2>
            <ul>
                <li><a href="?controller=dashboard">📊 Dashboard</a></li>
                <li><a href="?controller=clientes">👥 Clientes</a></li>
                <li><a href="?controller=reservas">📅 Reservas</a></li>
                <li><a href="?controller=servicios">✂️ Servicios</a></li>
                <li><a href="?controller=empleados">💈 Empleados</a></li>
                <li><a href="?controller=pagos">💰 Pagos</a></li>
                <li><a href="?controller=reportes">📈 Reportes</a></li>
                <li><a href="?controller=auth&action=logout">🚪 Cerrar Sesión</a></li>
            </ul>
        </div>
        
        <div class="content">
            <div class="header">
                <h1>Dashboard</h1>
                <div class="welcome">
                    Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?>
                    <a href="?controller=auth&action=logout" class="btn-logout">Cerrar Sesión</a>
                </div>
            </div>
            
            <div class="dashboard-cards">
                <div class="card">
                    <h3>📋 Reservas Pendientes</h3>
                    <div class="number">0</div>
                </div>
                
                <div class="card">
                    <h3>✅ Atendidas Hoy</h3>
                    <div class="number">0</div>
                </div>
                
                <div class="card">
                    <h3>👥 Clientes Activos</h3>
                    <div class="number">0</div>
                </div>
                
                <div class="card">
                    <h3>💰 Ingresos del Mes</h3>
                    <div class="number">$0</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>