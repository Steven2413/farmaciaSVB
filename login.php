<?php
session_start();
include "config/conexion.php";

if ($_POST) {
    $usuario = trim($_POST['usuario']);
    $password = md5($_POST['password']);

    // Usar prepared statements para prevenir SQL injection
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE usuario=? AND password=? AND estado=1");
    $stmt->bind_param("ss", $usuario, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $datos = $result->fetch_assoc();

        $_SESSION['id'] = $datos['id'];
        $_SESSION['usuario'] = $datos['usuario'];
        $_SESSION['rol'] = $datos['rol'];

        header("Location: admin/index.php");

        exit;
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Farmacia SVB</title>
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="login-container">
        <div class="login-wrapper">
            <div class="login-left">
                <div class="logo-container">
                    <?php if(file_exists('img/LogoFarm.png')): ?>
                        <img src="img/LogoFarm.png" alt="Logo Farmacia" class="logo">
                    <?php endif; ?>
                    <h1>Farmacia SVB</h1>
                    <p>Sistema de Gestión</p>
                </div>
                <div class="decoration">
                    <div class="circle circle-1"></div>
                    <div class="circle circle-2"></div>
                    <div class="circle circle-3"></div>
                </div>
            </div>

            <div class="login-right">
                <div class="login-form-container">
                    <div class="form-header">
                        <h2>Bienvenido</h2>
                        <p>Ingresa tus credenciales para continuar</p>
                    </div>
                    <!-- "Solo muestra el mensaje de error si la variable $error contiene algo."  -->
                    <?php if(!empty($error)): ?>
                        <div class="error-message" id="errorMessage">
                            <i class="fas fa-exclamation-circle"></i>
                            <span><?php echo htmlspecialchars($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <!-- crea la caja de texto donde el usuario escribe su nombre de usuario -->
                    <form method="POST" class="login-form" id="loginForm">
                        <div class="input-group">
                            <i class="fas fa-user input-icon"></i>
                            <input
                                type="text"
                                name="usuario"
                                placeholder="Usuario"
                                required
                                autocomplete="username"
                                id="usuario"
                            >
                        </div>

                        <!-- Se utliza para escribir la contraseña y cuenta con un boton para ocultarlo y mostrarlo -->
                        <div class="input-group">
                            <i class="fas fa-lock input-icon"></i>
                            <input
                                type="password"
                                name="password"
                                placeholder="Contraseña"
                                required
                                autocomplete="current-password"
                                id="password"
                            >
                            <button type="button" class="toggle-password" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" name="remember">
                                <span>Recordarme</span>
                            </label>
                        </div>

                        <button type="submit" class="submit-btn" id="submitBtn">
                            <span class="btn-text">Iniciar Sesión</span>
                            <i class="fas fa-spinner fa-spin btn-loader" style="display: none;"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Para ver la contraseña en texto o oculto
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        if (togglePassword) {
            togglePassword.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.querySelector('i').classList.toggle('fa-eye');
                this.querySelector('i').classList.toggle('fa-eye-slash');
            });
        }

        // Envío del formulario con estado de carga
        const loginForm = document.getElementById('loginForm');
        const submitBtn = document.getElementById('submitBtn');

        if (loginForm) {
            loginForm.addEventListener('submit', function(e) {
                const btnText = submitBtn.querySelector('.btn-text');
                const btnLoader = submitBtn.querySelector('.btn-loader');

                btnText.style.display = 'none';
                btnLoader.style.display = 'inline-block';
                submitBtn.disabled = true;
            });
        }

        // Oculta el mensaje de error despues de 5 sec
        const errorMessage = document.getElementById('errorMessage');
        if (errorMessage) {
            setTimeout(function() {
                errorMessage.style.opacity = '1';
                setTimeout(function() {
                    errorMessage.style.display = 'none';
                }, 300);
            }, 5000);
        }

        // Animacion cuando el input recibe el enfoque
        const inputs = document.querySelectorAll('.input-group input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });

            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.parentElement.classList.remove('focused');
                }
            });

            // Verifica si el input tiene algun valor al carga a una pagina
            if (input.value) {
                input.parentElement.classList.add('focused');
            }
        });
    </script>
</body>
</html>
