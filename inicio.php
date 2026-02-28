<?php
    // Iniciamos sessión
    session_start();

    // Comprobación para ver si se ha realizado el login.
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
        // Si no está logueado, redirigir al login
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit();
    }

    // Conectar con la base de datos
    require_once 'actions/login.php';
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Fatal Error: " . $conn->connect_error);
    }

    // Obtener estadísticas del sistema
    // Total de artículos
    $query_articulos = "SELECT COUNT(*) as total FROM articulos";
    $result_articulos = $conn->query($query_articulos);
    $total_articulos = $result_articulos->fetch_assoc()['total'];

    // Total de almacenes
    $query_almacenes = "SELECT COUNT(*) as total FROM almacenes";
    $result_almacenes = $conn->query($query_almacenes);
    $total_almacenes = $result_almacenes->fetch_assoc()['total'];

    // Total de unidades en stock
    $query_stock = "SELECT SUM(cantidad) as total FROM stock";
    $result_stock = $conn->query($query_stock);
    $total_stock = $result_stock->fetch_assoc()['total'] ?? 0;

    // Valor total del inventario
    $query_valor = "SELECT SUM(s.cantidad * a.valor) as total FROM stock s 
                    INNER JOIN articulos a ON s.id_articulo = a.id";
    $result_valor = $conn->query($query_valor);
    $valor_total = $result_valor->fetch_assoc()['total'] ?? 0;

    // Artículos con stock bajo (menos de 10 unidades) - OBTENER LISTADO DETALLADO
    $query_stock_bajo = "SELECT a.codigo_articulo, a.descripcion, SUM(s.cantidad) as total_stock
                         FROM articulos a
                         INNER JOIN stock s ON a.id = s.id_articulo
                         WHERE s.cantidad > 0
                         GROUP BY a.id, a.codigo_articulo, a.descripcion
                         HAVING SUM(s.cantidad) < 10
                         ORDER BY total_stock ASC, a.codigo_articulo ASC";
    $result_stock_bajo = $conn->query($query_stock_bajo);
    $articulos_stock_bajo = [];
    if ($result_stock_bajo) {
        while ($row = $result_stock_bajo->fetch_assoc()) {
            $articulos_stock_bajo[] = $row;
        }
    }

    // Artículos sin stock - OBTENER LISTADO DETALLADO
    $query_sin_stock = "SELECT a.codigo_articulo, a.descripcion, a.valor
                        FROM articulos a 
                        WHERE NOT EXISTS (
                            SELECT 1 FROM stock s 
                            WHERE s.id_articulo = a.id AND s.cantidad > 0
                        )
                        ORDER BY a.codigo_articulo ASC";
    $result_sin_stock = $conn->query($query_sin_stock);
    $articulos_sin_stock = [];
    if ($result_sin_stock) {
        while ($row = $result_sin_stock->fetch_assoc()) {
            $articulos_sin_stock[] = $row;
        }
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Marticor ERP - Inicio</title>
        <meta name="author" content="Daniel Martinez">
        <!-- Fuente Google -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Css -->
        <link rel="stylesheet" href="css/styles.css">

        <!-- Estilo para dejar "marcada" la pestaña donde estamos -->
        <style>
            .inicio{
                border-bottom: 3px solid white;
                text-decoration: none;
            }

            /* Estilos para las tarjetas de resumen */
            .stats-container {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin: 30px 0;
            }

            .stat-card {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                border-radius: 15px;
                padding: 25px;
                color: white;
                box-shadow: 0 4px 15px rgba(0,0,0,0.1);
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .stat-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            }

            .stat-card.blue {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .stat-card.warning {
                background: linear-gradient(135deg, #ff3b3b 0%, #93091c 100%);
            }

            .stat-card.orange {
                background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            }

            .stat-card.purple {
                background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            }

            .stat-card.red {
                background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            }

            .stat-card.teal {
                background: linear-gradient(135deg, #5585ff 0%, #55a3fc 100%);
            }

            .stat-icon {
                font-size: 2.5rem;
                margin-bottom: 10px;
            }

            .stat-number {
                font-size: 2.5rem;
                font-weight: 700;
                margin: 10px 0;
            }

            .stat-label {
                font-size: 1rem;
                opacity: 0.9;
                text-transform: uppercase;
                letter-spacing: 1px;
                font-weight: bold;
            }

            .welcome-section {
                background: white;
                border-radius: 15px;
                padding: 30px;
                margin-bottom: 30px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            }

            .alert-section {
                margin-top: 30px;
            }

            .alert-custom {
                border-left: 4px solid;
                border-radius: 8px;
                padding: 15px 20px;
                margin-bottom: 15px;
            }

            .alert-warning-custom {
                background-color: #fff3cd;
                border-left-color: #ffc107;
                color: #856404;
            }

            .alert-danger-custom {
                background-color: #f8d7da;
                border-left-color: #dc3545;
                color: #721c24;
            }

            .articulos-tabla {
                margin-top: 15px;
                border-collapse: separate;
                border-spacing: 0;
                width: 100%;
                background: white;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }

            .articulos-tabla thead {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }

            .articulos-tabla thead th {
                color: white;
                font-weight: 600;
                padding: 12px;
                text-align: left;
                font-size: 0.9rem;
            }

            .articulos-tabla tbody tr {
                transition: background-color 0.2s ease;
                border-bottom: 1px solid #e0e0e0;
            }

            .articulos-tabla tbody tr:hover {
                background-color: #f8f9ff;
            }

            .articulos-tabla tbody td {
                padding: 10px 12px;
                font-size: 0.9rem;
            }

            .articulos-tabla tbody tr:last-child {
                border-bottom: none;
            }

            .badge-stock {
                display: inline-block;
                padding: 4px 10px;
                border-radius: 12px;
                font-size: 0.85rem;
                font-weight: 600;
            }

            .badge-stock.bajo {
                background-color: #fff3cd;
                color: #856404;
                border: 1px solid #ffc107;
            }

            .badge-stock.agotado {
                background-color: #f8d7da;
                color: #721c24;
                border: 1px solid #dc3545;
            }

            .alert-section h4 {
                color: #667eea;
                font-weight: 700;
            }
        </style>
    </head>

    <body>    
        <!-- NAVBAR -->
        <?php include 'navbar/nav.php'; ?>
        <div class="principal p-4">
            <!-- Sección de bienvenida -->
            <div class="welcome-section">
                <h2>Hola <?= $_SESSION['login']; ?> - Bienvenido a Marticor ERP 👋</h2>
                <p class="mb-0">Tu programa de gestión de almacenes</p>
            </div>

            <!-- Resumen de estadísticas -->
            <h3 class="mb-3">📊 Resumen del Sistema</h3>
            <div class="stats-container">
                <!-- Tarjeta: Total Artículos -->
                <div class="stat-card blue">
                    <div class="stat-icon">📦</div>
                    <div class="stat-number"><?= number_format($total_articulos) ?></div>
                    <div class="stat-label">Artículos Totales</div>
                </div>

                <!-- Tarjeta: Total Almacenes -->
                <div class="stat-card teal">
                    <div class="stat-icon">🏪</div>
                    <div class="stat-number"><?= number_format($total_almacenes) ?></div>
                    <div class="stat-label">Almacenes</div>
                </div>

                <!-- Tarjeta: Unidades en Stock -->
                <div class="stat-card orange">
                    <div class="stat-icon">📊</div>
                    <div class="stat-number"><?= number_format($total_stock) ?></div>
                    <div class="stat-label">Unidades en Stock</div>
                </div>

                <!-- Tarjeta: Valor Total -->
                <div class="stat-card purple">
                    <div class="stat-icon">💰</div>
                    <div class="stat-number"><?= number_format($valor_total, 2) ?> €</div>
                    <div class="stat-label">Valor Total Inventario</div>
                </div>

                <!-- Tarjeta: Stock Bajo -->
                <div class="stat-card red">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-number"><?= count($articulos_stock_bajo) ?></div>
                    <div class="stat-label">Artículos Stock Bajo</div>
                </div>

                <!-- Tarjeta: Sin Stock -->
                <div class="stat-card warning">
                    <div class="stat-icon">🚫</div>
                    <div class="stat-number"><?= count($articulos_sin_stock) ?></div>
                    <div class="stat-label">Artículos Sin Stock</div>
                </div>
            </div>

            <!-- Alertas si hay stock bajo o sin stock -->
            <?php if (count($articulos_stock_bajo) > 0 || count($articulos_sin_stock) > 0): ?>
            <div class="alert-section">
                <h4 class="mb-3">⚠️ Alertas de Inventario</h4>
                
                <?php if (count($articulos_stock_bajo) > 0): ?>
                <div class="alert-custom alert-warning-custom">
                    <strong>⚠️ Atención:</strong> Hay <?= count($articulos_stock_bajo) ?> artículo(s) con stock bajo (menos de 10 unidades). 
                    Considere realizar un pedido de reposición.
                    
                    <table class="articulos-tabla">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Código</th>
                                <th style="width: 50%;">Descripción</th>
                                <th style="width: 15%;">Stock Total</th>
                                <th style="width: 15%;">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articulos_stock_bajo as $articulo): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($articulo['codigo_articulo']) ?></strong></td>
                                <td><?= htmlspecialchars($articulo['descripcion']) ?></td>
                                <td><strong><?= $articulo['total_stock'] ?></strong> unidades</td>
                                <td><span class="badge-stock bajo">Stock Bajo</span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>

                <?php if (count($articulos_sin_stock) > 0): ?>
                <div class="alert-custom alert-danger-custom">
                    <strong>🚫 Importante:</strong> Hay <?= count($articulos_sin_stock) ?> artículo(s) sin stock disponible. 
                    Se recomienda revisar y reponer lo antes posible.
                    
                    <table class="articulos-tabla">
                        <thead>
                            <tr>
                                <th style="width: 20%;">Código</th>
                                <th style="width: 55%;">Descripción</th>
                                <th style="width: 15%;">Valor Unit.</th>
                                <th style="width: 10%;">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($articulos_sin_stock as $articulo): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($articulo['codigo_articulo']) ?></strong></td>
                                <td><?= htmlspecialchars($articulo['descripcion']) ?></td>
                                <td><?= number_format($articulo['valor'], 2) ?> €</td>
                                <td><span class="badge-stock agotado">Agotado</span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Información de contacto -->
            <div class="welcome-section mt-4">
                <h4>📧 Soporte Técnico</h4>
                <p>Si tienes algún problema, por favor contacte con: <a href="mailto:marticorerp@gmail.com">marticorerp@gmail.com</a></p>
                <p class="mb-0">Le responderemos lo antes posible, muchas gracias.</p>
            </div>
        </div>

        <?php $conn->close(); ?>

        <!-- Bootstrap Popper.js para el navbar colapsable -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>