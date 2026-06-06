<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto - FARMACIA SVB</title>
    <link rel="stylesheet" href="../css/general.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .contact-container {
            padding: 60px 20px;
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }

        .contact-info-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 30px;
        }

        .contact-icon {
            font-size: 24px;
            color: var(--primary);
            background: rgba(0, 168, 132, 0.1);
            width: 50px;
            height: 50px;
            line-height: 50px;
            text-align: center;
            border-radius: 50%;
            margin-right: 20px;
            flex-shrink: 0;
        }

        .contact-item h3 {
            color: var(--primary-dark);
            margin-bottom: 5px;
            font-size: 18px;
        }

        .contact-item p {
            color: var(--text-light);
            line-height: 1.6;
        }

        .contact-form-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .contact-form-card h2 {
            color: var(--primary-dark);
            margin-bottom: 25px;
            font-size: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-group input:focus, .form-group textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 168, 132, 0.1);
        }

        .map-container {
            max-width: 1200px;
            margin: 0 auto 60px;
            padding: 0 20px;
        }

        .map-container iframe {
            width: 100%;
            height: 400px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        @media (max-width: 768px) {
            .contact-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

<header>
    <img src="../img/LogoFarm.png" alt="Logo FARMACIA SVB" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3063/3063206.png'">
    <div class="titulo">FARMACIA SVB</div>
</header>

<div class="topnav">
    <a href="home.php">Inicio</a>
    <a href="ofertas.php">Catálogo / Ofertas</a>
    <a class="active" href="contacto.php">Contacto</a>
    <a href="sobre-nosotros.php">Sobre Nosotros</a>
    <a href="dashboard.php"><i class="fas fa-user-circle"></i> Mi Cuenta</a>
</div>

<div class="hero-section" style="min-height: 300px; margin-bottom: 0;">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Ponte en Contacto</h1>
        <p>Estamos aquí para escucharte y resolver cualquier duda que tengas sobre nuestros servicios.</p>
    </div>
</div>

<div class="contact-container">
    <div class="contact-info-card">
        <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div>
                <h3>Nuestra Dirección</h3>
                <p>Autopista Duarte, km 1½, Reparto Universitario.<br>Santiago de los Caballeros, República Dominicana</p>
            </div>
        </div>

        <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
            <div>
                <h3>Teléfono de Contacto</h3>
                <p>+849-503-5524</p>
            </div>
        </div>

        <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-envelope"></i></div>
            <div>
                <h3>Correo Electrónico</h3>
                <p>farmaciasvb@gmail.com</p>
            </div>
        </div>

        <div class="contact-item">
            <div class="contact-icon"><i class="fas fa-clock"></i></div>
            <div>
                <h3>Horario de Atención</h3>
                <p>
                    Lunes a Viernes: 8:00 AM - 8:00 PM<br>
                    Sábados: 9:00 AM - 6:00 PM<br>
                    Domingos: 10:00 AM - 4:00 PM
                </p>
            </div>
        </div>
    </div>

    <div class="contact-form-card">
        <h2>Envíanos un Mensaje</h2>
        <form>
            <div class="form-group">
                <input type="text" placeholder="Tu Nombre Completo" required>
            </div>
            <div class="form-group">
                <input type="email" placeholder="Tu Correo Electrónico" required>
            </div>
            <div class="form-group">
                <input type="text" placeholder="Asunto" required>
            </div>
            <div class="form-group">
                <textarea placeholder="Escribe tu mensaje aquí..." rows="5" required></textarea>
            </div>
            <button type="button" class="btn-svb" style="width: 100%; font-size: 18px;" onclick="alert('Funcionalidad de correo próximamente disponible.')">
                <i class="fas fa-paper-plane"></i> Enviar Mensaje
            </button>
        </form>
    </div>
</div>

<div class="map-container">
    <h2 style="text-align: center; color: var(--primary-dark); margin-bottom: 30px;">Encuéntranos en el Mapa</h2>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15049.108063095755!2d-70.70281117215093!3d19.443619803818144!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8eb1cf64929050fb%3A0x4f33915a6b4a939a!2sPontificia%20Universidad%20Cat%C3%B3lica%20Madre%20y%20Maestra!5e0!3m2!1ses-419!2sdo!4v1739644652336!5m2!1ses-419!2sdo" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>

<!-- FOOTER MODERNO -->
<footer class="modern-footer" style="margin-top: 0;">
    <div class="footer-content">
        <div class="footer-col">
            <h4>FARMACIA SVB</h4>
            <p>Tu aliado confiable en salud y bienestar. Proveemos medicamentos éticos y productos de cuidado personal con los mejores estándares.</p>
        </div>
        <div class="footer-col">
            <h4>Enlaces Rápidos</h4>
            <ul>
                <li><a href="home.php"><i class="fas fa-angle-right"></i> Inicio</a></li>
                <li><a href="ofertas.php"><i class="fas fa-angle-right"></i> Catálogo</a></li>
                <li><a href="sobre-nosotros.php"><i class="fas fa-angle-right"></i> Sobre Nosotros</a></li>
                <li><a href="contacto.php"><i class="fas fa-angle-right"></i> Contacto</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Contacto</h4>
            <ul>
                <li><i class="fas fa-map-marker-alt"></i> Av. Principal 123, Ciudad</li>
                <li><i class="fas fa-phone"></i> +1 234 567 890</li>
                <li><i class="fas fa-envelope"></i> info@farmaciasvb.com</li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Farmacia SVB. Todos los derechos reservados.</p>
    </div>
</footer>

</body>
</html>
