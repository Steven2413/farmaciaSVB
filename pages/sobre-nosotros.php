<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nosotros - FARMACIA SVB</title>
    <link rel="stylesheet" href="../css/general.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .about-container {
            max-width: 1200px;
            margin: -50px auto 60px;
            padding: 0 20px;
            position: relative;
            z-index: 5;
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .about-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .about-card.reverse {
            flex-direction: row-reverse;
        }

        .about-content {
            flex: 1;
        }

        .about-icon {
            font-size: 60px;
            color: var(--primary);
            background: rgba(0, 168, 132, 0.1);
            width: 120px;
            height: 120px;
            line-height: 120px;
            text-align: center;
            border-radius: 50%;
            flex-shrink: 0;
            box-shadow: 0 10px 20px rgba(0, 168, 132, 0.1);
        }

        .about-content h2 {
            color: var(--primary-dark);
            font-size: 32px;
            margin-bottom: 20px;
        }

        .about-content p, .about-content ul {
            color: var(--text-light);
            font-size: 18px;
            line-height: 1.8;
        }

        .about-content ul {
            list-style: none;
        }

        .about-content ul li {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .about-content ul li i {
            color: var(--primary);
            margin-right: 15px;
            font-size: 20px;
        }

        @media (max-width: 900px) {
            .about-card, .about-card.reverse {
                flex-direction: column;
                text-align: center;
                padding: 30px;
            }
            .about-content ul li {
                justify-content: center;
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
    <a href="contacto.php">Contacto</a>
    <a class="active" href="sobre-nosotros.php">Sobre Nosotros</a>
    <a href="dashboard.php"><i class="fas fa-user-circle"></i> Mi Cuenta</a>
</div>

<div class="hero-section" style="min-height: 400px;">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Conoce Nuestra Historia</h1>
        <p>Años de dedicación, confianza y profesionalismo cuidando de tu salud y la de tu familia.</p>
    </div>
</div>

<div class="about-container">
    
    <div class="about-card">
        <div class="about-icon"><i class="fas fa-history"></i></div>
        <div class="about-content">
            <h2>Nuestra Historia</h2>
            <p>
                Farmacia SVB es una empresa comprometida con la salud y el bienestar de nuestros clientes. 
                Con años de experiencia en el sector farmacéutico, nos dedicamos a ofrecer productos de calidad 
                y un servicio excepcional que marca la diferencia en cada atención.
            </p>
        </div>
    </div>
    
    <div class="about-card reverse">
        <div class="about-icon"><i class="fas fa-bullseye"></i></div>
        <div class="about-content">
            <h2>Nuestra Misión</h2>
            <p>
                Proporcionar productos farmacéuticos de alta calidad y servicios de salud accesibles para toda 
                la comunidad, manteniendo siempre los más altos estándares de profesionalismo y atención al cliente, 
                garantizando que cada persona reciba el mejor trato posible.
            </p>
        </div>
    </div>
    
    <div class="about-card">
        <div class="about-icon"><i class="fas fa-heartbeat"></i></div>
        <div class="about-content">
            <h2>Nuestros Valores</h2>
            <ul>
                <li><i class="fas fa-check-circle"></i> Compromiso inquebrantable con la salud y bienestar.</li>
                <li><i class="fas fa-check-circle"></i> Excelencia y calidez en el servicio al cliente.</li>
                <li><i class="fas fa-check-circle"></i> Integridad y transparencia en todos nuestros procesos.</li>
                <li><i class="fas fa-check-circle"></i> Innovación constante en tecnología de salud.</li>
            </ul>
        </div>
    </div>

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

</body>
</html>
