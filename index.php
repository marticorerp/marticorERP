<?php
    // Iniciamos sesión
    session_start(); 

    // Si ya está logueado, redirigir directamente
    if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
        header('Location: inicio.php');
        exit();
    }
    
    require_once 'actions/login.php'; // Login para conectar con db  
    $conn = new mysqli($servername, $username, $password, $dbname); 

    if ($conn->connect_error) {
        die("Fatal Error: " . $conn->connect_error);
    }

    // PROCESAR FORMULARIO ANTES DE CUALQUIER HTML
    $error = '';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Guardamos el login y password introducidos.
        $login = $_POST['login'];
        $password = $_POST['password'];

        // Consultamos la base de datos para ver si el usuario existe
        $query = 'SELECT * FROM usuarios WHERE login = ?';
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $login);
        $stmt->execute();
        $result = $stmt->get_result();

        // Usuario encontrado:
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();

            // Verificar si la contraseña es correcta
            if (password_verify($password, $row['password'])) {
                $_SESSION['loggedin'] = true;
                $_SESSION['login'] = $row['login'];
                $_SESSION['id'] = $row['id'];
                $_SESSION['grupo_usuario'] = $row['grupo_usuario'];

                // Redirigir al panel principal
                header('Location: inicio.php');
                exit();
            } else {
                $error = 'Usuario o contraseña incorrectos';
            }
        } else {
            $error = 'Usuario o contraseña incorrectos';
        }

        $stmt->close();
    }
    $conn->close();
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Marticor ERP - Login</title>
        <meta name="author" content="Daniel Martinez">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Fuente Google -->
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="css/styles.css">
        
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Montserrat', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }

            .login-container {
                background: white;
                border-radius: 20px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                overflow: hidden;
                max-width: 900px;
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
                animation: fadeInUp 0.6s ease;
            }

            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            @media (max-width: 768px) {
                .login-container {
                    grid-template-columns: 1fr;
                }
                .login-side {
                    display: none;
                }
            }

            .login-side {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                padding: 50px 40px;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                color: white;
                text-align: center;
            }

            .login-side h1 {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 20px;
            }

            .login-side p {
                font-size: 1.1rem;
                opacity: 0.9;
                line-height: 1.6;
            }

            .login-icon {
                font-size: 5rem;
                margin-bottom: 30px;
            }

            .login-form-side {
                padding: 50px 40px;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .logo-container {
                text-align: center;
                margin-bottom: 30px;
            }

            .logo-container img {
                max-width: 150px;
                height: auto;
            }

            .login-form-side h2 {
                color: #333;
                font-weight: 700;
                margin-bottom: 10px;
                font-size: 1.8rem;
                text-align: center;
            }

            .subtitle {
                color: #666;
                margin-bottom: 30px;
                text-align: center;
                font-size: 0.95rem;
            }

            .form-group {
                margin-bottom: 25px;
            }

            .form-group label {
                display: block;
                margin-bottom: 8px;
                color: #333;
                font-weight: 600;
                font-size: 0.9rem;
            }

            .form-group input {
                width: 100%;
                padding: 14px 18px;
                border: 2px solid #e0e0e0;
                border-radius: 10px;
                font-size: 1rem;
                transition: all 0.3s ease;
                font-family: 'Montserrat', sans-serif;
            }

            .form-group input:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            }

            .form-group input::placeholder {
                color: #999;
            }

            .input-icon {
                position: relative;
            }

            .input-icon input {
                padding-left: 45px;
            }

            .input-icon::before {
                content: attr(data-icon);
                position: absolute;
                left: 15px;
                top: 50%;
                transform: translateY(-50%);
                font-size: 1.2rem;
                color: #999;
            }

            .btn-login {
                width: 100%;
                padding: 14px;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                border: none;
                border-radius: 10px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 10px;
            }

            .btn-login:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
            }

            .btn-login:active {
                transform: translateY(0);
            }

            .error-message {
                background: #fee;
                border-left: 4px solid #dc3545;
                color: #c82333;
                padding: 15px 20px;
                border-radius: 8px;
                margin-bottom: 20px;
                font-size: 0.95rem;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .error-icon {
                font-size: 1.2rem;
            }

            .footer-text {
                text-align: center;
                margin-top: 25px;
                color: #999;
                font-size: 0.85rem;
            }

            /* Estilo para el botón de manual */
            .btn-manual {
                width: 100%;
                padding: 14px;
                /* Degradado en tonos verdes para diferenciarlo del login */
                background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
                color: white;
                border: none;
                border-radius: 10px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-top: 20px; /* Espacio superior */
                text-decoration: none;
                display: inline-block;
                text-align: center;
            }

            .btn-manual:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(17, 153, 142, 0.3);
                color: white;
            }

            .btn-manual:active {
                transform: translateY(0);
            }

            .test-credentials {
                background-color: #fff3b0;  /* Amarillo claro */
                color: #000;                 /* Letras negras */
                padding: 12px 15px;
                border-radius: 10px;
                font-weight: 600;
                margin-bottom: 25px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            }
        </style>
    </head>

    <body>
        <div class="login-container">
            <!-- Lado izquierdo decorativo -->
            <div class="login-side">
                <div class="logo-container">
                    <img src="img/mainlogo-blanco.png" alt="Marticor ERP Logo">
                </div>
                <h1>Marticor ERP</h1>
                <p>Sistema integral de gestión de almacenes y control de inventario</p>
                <a href="documentacion.html" target="_blank" class="btn-manual">
                    Ver Manual Técnico
                </a>
            </div>

            <!-- Lado derecho con formulario -->
            <div class="login-form-side">
                <h2 style="margin-top:-30px;">Iniciar Sesión</h2>
                <p class="subtitle">Ingresa tus credenciales para acceder <br>(Ej: almacen / almacen)</p>
                <?php if ($error): ?>
                <div class="error-message">
                    <span class="error-icon">⚠️</span>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="login">Usuario</label>
                        <div class="input-icon" data-icon="👤">
                            <input 
                                type="text" 
                                id="login" 
                                name="login" 
                                placeholder="Ingresa tu usuario"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="input-icon" data-icon="🔒">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Ingresa tu contraseña"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        Entrar al Sistema
                    </button>
                </form>

                <div class="footer-text">
                    Marticor ERP &copy; 2025 - Desarrollado por Daniel Martinez
                </div>
            </div>
        </div>
    </body>
</html>
