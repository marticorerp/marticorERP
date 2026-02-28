<?php
    //iniciamos session
    session_start();

    require_once 'actions/login.php'; // Login para conectar con db  
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Filtro Seguridad Login: Entramos si hay login hecho y pertenecemos al grupo usuario "administrador"
    if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['grupo_usuario'] !== 'administrador') {
        session_unset();
        session_destroy();
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Marticor ERP - Admin Panel</title>
    <meta name="author" content="Daniel Martinez">
    <!-- Fuente Google -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Css -->
    <link rel="stylesheet" href="css/styles.css">

    <!-- Estilo para dejar "marcada" la pestaña donde estamos -->
    <style>
        .admin{
            border-bottom: 3px solid white;
            text-decoration: none;
        }

        /* Estilos profesionales para el panel de administración */
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .admin-header h2 {
            margin: 0;
            font-weight: 700;
            font-size: 1.8rem;
        }

        .admin-header p {
            margin: 5px 0 0 0;
            opacity: 0.9;
        }

        .admin-cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .admin-card {
            background: white;
            border-radius: 12px;
            padding: 25px 20px;
            text-align: center;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            font-size: 0.95rem;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            position: relative;
            overflow: hidden;
        }

        .admin-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
            color: #667eea;
        }

        .admin-card:hover::before {
            transform: scaleX(1);
        }

        .admin-card-icon {
            font-size: 2.5rem;
            margin-bottom: 12px;
            display: block;
        }

        .admin-card-title {
            display: block;
            margin-top: 10px;
            letter-spacing: 0.5px;
        }
    </style>
    
</head>
<body>
    <?php include 'navbar/nav.php'; ?>

    <div class="principal p-4">
        <div class="admin-header">
            <h2>⚙️ Panel de Administración</h2>
            <p>Gestión completa del sistema Marticor ERP</p>
        </div>

        <div class="admin-cards-container">
            <a class="admin-card" href="crear-usuario-form.php">
                <span class="admin-card-icon">👤</span>
                <span class="admin-card-title">CREAR NUEVO USUARIO</span>
            </a>
            <a class="admin-card" href="borrar-usuario-form.php">
                <span class="admin-card-icon">🗑️</span>
                <span class="admin-card-title">BORRAR USUARIO</span>
            </a>
            <a class="admin-card" href="crear-articulo-form.php">
                <span class="admin-card-icon">➕</span>
                <span class="admin-card-title">CREAR ARTÍCULO NUEVO</span>
            </a>
            <a class="admin-card" href="baja-articulo-form.php">
                <span class="admin-card-icon">📦</span>
                <span class="admin-card-title">BORRAR ARTÍCULO</span>
            </a>
            <a class="admin-card" href="modificar-valor-articulos.php">
                <span class="admin-card-icon">💰</span>
                <span class="admin-card-title">MODIFICAR VALOR ARTÍCULO</span>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
