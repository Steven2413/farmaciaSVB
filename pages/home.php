<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FARMACIA SVB - Tu salud en buenas manos</title>
    <!-- CSS y Fuentes -->
    <link rel="stylesheet" href="../css/general.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header>
    <img src="../img/LogoFarm.png" alt="Logo FARMACIA SVB" onerror="this.src='https://cdn-icons-png.flaticon.com/512/3063/3063206.png'">
    <div class="titulo">FARMACIA SVB</div>
</header>

<div class="topnav">
    <a class="active" href="home.php">Inicio</a>
    <a href="ofertas.php">Catálogo / Ofertas</a>
    <a href="contacto.php">Contacto</a>
    <a href="sobre-nosotros.php">Sobre Nosotros</a>
    <a href="dashboard.php"><i class="fas fa-user-circle"></i> Mi Cuenta</a>
</div>

<!-- HERO SECTION CON EFECTO PARALLAX Y GLASSMORPHISM -->
<div class="hero-section">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Tu bienestar es nuestra prioridad</h1>
        <p>Descubre una nueva forma de cuidar tu salud con nuestros productos de alta calidad, entregas rápidas y atención personalizada 24/7.</p>
        <div class="hero-buttons">
            <a href="ofertas.php" class="btn-svb"><i class="fas fa-shopping-bag"></i> Ver Catálogo</a>
        </div>
    </div>
</div>

<!-- TARJETAS DE CARACTERÍSTICAS (GLASSMORPHISM) -->
<div class="features-grid">
    <div class="feature-card">
        <i class="fas fa-shipping-fast feature-icon"></i>
        <h3>Envío Inmediato</h3>
        <p>Recibe tus medicamentos en la puerta de tu casa en tiempo récord con nuestro sistema de delivery seguro.</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-shield-alt feature-icon"></i>
        <h3>Calidad Certificada</h3>
        <p>Todos nuestros productos provienen de laboratorios reconocidos y cumplen con los más altos estándares.</p>
    </div>
    <div class="feature-card">
        <i class="fas fa-user-md feature-icon"></i>
        <h3>Asesoría Médica</h3>
        <p>Contamos con profesionales de la salud listos para resolver tus dudas antes de cualquier compra.</p>
    </div>
</div>

<!-- SLIDER DE OFERTAS RENOVADO -->
<h2 style="text-align: center; color: var(--primary-dark); font-size: 36px; margin: 40px 0 10px;">Promociones Destacadas</h2>
<p style="text-align: center; color: var(--text-light); margin-bottom: 20px;">Aprovecha nuestros descuentos de temporada</p>

<div class="slideshow-container">
    <div class="mySlides fade">
        <img src="../img/BannerOfertas.png" alt="Banner Ofertas" onerror="this.src='https://images.unsplash.com/photo-1550831107-1553da8c8464?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'">
        <div class="text">Oferta Fin de Temporada</div>
    </div>

    <div class="mySlides fade">
        <img src="../img/APP.png" alt="App Farmacia" onerror="this.src='https://images.unsplash.com/photo-1576602976047-174e57a47881?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'">
        <div class="text">Descarga Nuestra App</div>
    </div>

    <div class="mySlides fade">
        <img src="../img/OfertFarma.png" alt="Ofertas Farmacia" onerror="this.src='https://images.unsplash.com/photo-1631549916768-4119b2e5f926?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80'">
        <div class="text">Descuentos en Medicinas</div>
    </div>

    <a class="prev" onclick="plusSlides(-1)">❮</a>
    <a class="next" onclick="plusSlides(1)">❯</a>
</div>
<div style="text-align:center; margin-bottom: 60px;">
    <span class="dot" onclick="currentSlide(1)"></span>
    <span class="dot" onclick="currentSlide(2)"></span>
    <span class="dot" onclick="currentSlide(3)"></span>
</div>

<!-- FOOTER MODERNO -->
<footer class="modern-footer">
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

<script src="../js/slider.js"></script>

</body>
</html>
