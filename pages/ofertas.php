<?php
require_once "../config/conexion.php";

// Obtener ofertas activas
$ofertas = $conexion->query("SELECT * FROM ofertas WHERE estado=1 ORDER BY id DESC");

// Obtener término de búsqueda
$busqueda = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// Obtener productos con filtro de búsqueda
if (!empty($busqueda)) {
    $busqueda_escaped = $conexion->real_escape_string($busqueda);
    $productos = $conexion->query("SELECT * FROM productos WHERE stock > 0 AND nombre LIKE '%$busqueda_escaped%' ORDER BY id DESC");
} else {
    $productos = $conexion->query("SELECT * FROM productos WHERE stock > 0 ORDER BY id DESC LIMIT 12");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo / Ofertas - FARMACIA SVB</title>
    <link rel="stylesheet" href="../css/general.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .ofertas-container {
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .section-title {
            color: #046c54;
            margin: 40px 0 20px 0;
            font-size: 28px;
            border-bottom: 3px solid #00a884;
            padding-bottom: 10px;
        }
        
        .ofertas-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .oferta-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .oferta-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        .oferta-imagen {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #00a884, #046c54);
        }
        
        .oferta-content {
            padding: 20px;
        }
        
        .oferta-titulo {
            color: #00a884;
            font-size: 22px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        
        .oferta-descripcion {
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .productos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .producto-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        
        .producto-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        
        .producto-imagen {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: #f0f0f0;
        }
        
        .producto-content {
            padding: 15px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        
        .producto-nombre {
            color: #046c54;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
        }
        
        .producto-descripcion {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            flex-grow: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .producto-precio {
            color: #00a884;
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .producto-stock {
            color: #666;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .stock-disponible {
            color: #27ae60;
        }
        
        .stock-bajo {
            color: #e67e22;
        }
        
        .stock-agotado {
            color: #e74c3c;
        }
        
        .badge-oferta {
            background: linear-gradient(135deg, #00a884, #046c54);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 10px;
        }
        
        .no-ofertas, .no-productos {
            text-align: center;
            padding: 40px;
            color: #666;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .no-ofertas i, .no-productos i {
            font-size: 48px;
            color: #00a884;
            margin-bottom: 15px;
        }
        
        .search-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .search-box {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .search-input {
            width: 100%;
            padding: 15px 50px 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 30px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .search-input:focus {
            border-color: #00a884;
            box-shadow: 0 0 0 4px rgba(0, 168, 132, 0.1);
        }
        
        .search-button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            background: linear-gradient(135deg, #00a884, #046c54);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .search-button:hover {
            transform: translateY(-50%) scale(1.1);
            box-shadow: 0 4px 10px rgba(0, 168, 132, 0.3);
        }
        
        .search-button i {
            font-size: 18px;
        }
        
        .search-results-info {
            text-align: center;
            margin-top: 15px;
            color: #666;
            font-size: 14px;
        }
        
        .search-results-info strong {
            color: #00a884;
        }
        
        .producto-card.hidden {
            display: none;
        }
        
        .clear-search {
            margin-top: 10px;
            text-align: center;
        }
        
        .clear-search-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .clear-search-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(231, 76, 60, 0.3);
        }
        
        @media (max-width: 768px) {
            .ofertas-grid, .productos-grid {
                grid-template-columns: 1fr;
            }
            
            .section-title {
                font-size: 24px;
            }
            
            .search-container {
                padding: 15px;
            }
            
            .search-input {
                padding: 12px 45px 12px 15px;
                font-size: 14px;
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
    <a class="active" href="ofertas.php">Catálogo / Ofertas</a>
    <a href="contacto.php">Contacto</a>
    <a href="sobre-nosotros.php">Sobre Nosotros</a>
    <a href="dashboard.php"><i class="fas fa-user-circle"></i> Mi Cuenta</a>
</div>

<div class="ofertas-container">
    <h1 class="section-title">
        <i class="fas fa-tags"></i> Ofertas Especiales
    </h1>
    
    <?php if ($ofertas->num_rows > 0): ?>
        <div class="ofertas-grid">
            <?php while ($oferta = $ofertas->fetch_assoc()): ?>
                <div class="oferta-card">
                    <?php if ($oferta['imagen']): ?>
                        <img src="../img/ofertas/<?= htmlspecialchars($oferta['imagen']) ?>" 
                             alt="<?= htmlspecialchars($oferta['titulo']) ?>" 
                             class="oferta-imagen">
                    <?php else: ?>
                        <div class="oferta-imagen"></div>
                    <?php endif; ?>
                    <div class="oferta-content">
                        <h3 class="oferta-titulo"><?= htmlspecialchars($oferta['titulo']) ?></h3>
                        <?php if ($oferta['descripcion']): ?>
                            <p class="oferta-descripcion"><?= nl2br(htmlspecialchars($oferta['descripcion'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="no-ofertas">
            <i class="fas fa-tags"></i>
            <p>No hay ofertas disponibles en este momento.</p>
        </div>
    <?php endif; ?>
    
    <h2 class="section-title">
        <i class="fas fa-pills"></i> Productos Disponibles
    </h2>
    
    <div class="search-container">
        <form method="GET" action="ofertas.php" class="search-box" id="searchForm">
            <input 
                type="text" 
                name="buscar" 
                class="search-input" 
                placeholder="Buscar productos por nombre..." 
                value="<?= htmlspecialchars($busqueda) ?>"
                id="searchInput"
                autocomplete="off"
            >
            <button type="submit" class="search-button" title="Buscar">
                <i class="fas fa-search"></i>
            </button>
        </form>
        <?php if (!empty($busqueda)): ?>
            <div class="search-results-info">
                <strong><?= $productos->num_rows ?></strong> producto(s) encontrado(s) para "<strong><?= htmlspecialchars($busqueda) ?></strong>"
            </div>
            <div class="clear-search">
                <a href="ofertas.php" class="clear-search-btn">
                    <i class="fas fa-times"></i> Limpiar búsqueda
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <?php if ($productos->num_rows > 0): ?>
        <div class="productos-grid" id="productosGrid">
            <?php while ($producto = $productos->fetch_assoc()): ?>
                <div class="producto-card" data-nombre="<?= strtolower(htmlspecialchars($producto['nombre'])) ?>">
                    <?php if ($producto['imagen']): ?>
                        <img src="../img/productos/<?= htmlspecialchars($producto['imagen']) ?>" 
                             alt="<?= htmlspecialchars($producto['nombre']) ?>" 
                             class="producto-imagen">
                    <?php else: ?>
                        <div class="producto-imagen"></div>
                    <?php endif; ?>
                    <div class="producto-content">
                        <span class="badge-oferta">EN OFERTA</span>
                        <h3 class="producto-nombre"><?= htmlspecialchars($producto['nombre']) ?></h3>
                        <?php if ($producto['descripcion']): ?>
                            <p class="producto-descripcion"><?= htmlspecialchars($producto['descripcion']) ?></p>
                        <?php endif; ?>
                        <div class="producto-precio">$<?= number_format($producto['precio'], 2) ?></div>
                        <div class="producto-stock">
                            <?php if ($producto['stock'] > 10): ?>
                                <span class="stock-disponible">
                                    <i class="fas fa-check-circle"></i> En stock (<?= $producto['stock'] ?> unidades)
                                </span>
                            <?php elseif ($producto['stock'] > 0): ?>
                                <span class="stock-bajo">
                                    <i class="fas fa-exclamation-triangle"></i> Últimas unidades (<?= $producto['stock'] ?>)
                                </span>
                            <?php else: ?>
                                <span class="stock-agotado">
                                    <i class="fas fa-times-circle"></i> Agotado
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if ($producto['stock'] > 0): ?>
                            <div class="mt-2 text-center" style="margin-top: 15px;">
                                <a href="../admin/carrito.php?id=<?= $producto['id'] ?>" class="btn btn-svb" style="background: linear-gradient(135deg, #00a884, #046c54); color: white; padding: 8px 15px; border-radius: 20px; text-decoration: none; display: inline-block; font-weight: bold; width: 100%;">
                                    <i class="fas fa-shopping-cart"></i> Añadir al carrito
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="no-productos">
            <i class="fas fa-search"></i>
            <?php if (!empty($busqueda)): ?>
                <p>No se encontraron productos para "<strong><?= htmlspecialchars($busqueda) ?></strong>"</p>
                <p style="margin-top: 10px; font-size: 14px;">
                    <a href="ofertas.php" style="color: #00a884; text-decoration: underline;">Ver todos los productos</a>
                </p>
            <?php else: ?>
                <p>No hay productos disponibles en este momento.</p>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    // Búsqueda en tiempo real
    const searchInput = document.getElementById('searchInput');
    const productosGrid = document.getElementById('productosGrid');
    const productoCards = document.querySelectorAll('.producto-card');
    
    if (searchInput && productosGrid && productoCards.length > 0) {
        // Búsqueda en tiempo real mientras el usuario escribe
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let visibleCount = 0;
            
            productoCards.forEach(card => {
                const nombre = card.getAttribute('data-nombre') || '';
                
                if (nombre.includes(searchTerm)) {
                    card.classList.remove('hidden');
                    visibleCount++;
                } else {
                    card.classList.add('hidden');
                }
            });
            
            // Mostrar mensaje si no hay resultados, solo si hay búsqueda activa
            if (searchTerm.length > 0 && visibleCount === 0) {
                if (!document.querySelector('.no-results-message')) {
                    const noResults = document.createElement('div');
                    noResults.className = 'no-productos no-results-message';
                    noResults.innerHTML = `
                        <i class="fas fa-search"></i>
                        <p>No se encontraron productos para "<strong>${searchTerm}</strong>"</p>
                    `;
                    productosGrid.parentNode.insertBefore(noResults, productosGrid.nextSibling);
                }
            } else {
                const noResultsMsg = document.querySelector('.no-results-message');
                if (noResultsMsg) {
                    noResultsMsg.remove();
                }
            }
        });
        
        // Prevenir envío del formulario si está vacío
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                const value = searchInput.value.trim();
                if (value === '') {
                    e.preventDefault();
                    window.location.href = 'ofertas.php';
                }
            });
        }
    }
    
    // Resaltar el término de búsqueda en los resultados
    <?php if (!empty($busqueda)): ?>
    document.addEventListener('DOMContentLoaded', function() {
        const searchTerm = '<?= addslashes($busqueda) ?>';
        const nombreElements = document.querySelectorAll('.producto-nombre');
        
        nombreElements.forEach(element => {
            const text = element.textContent;
            const regex = new RegExp(`(${searchTerm})`, 'gi');
            element.innerHTML = text.replace(regex, '<mark style="background: #fff3cd; padding: 2px 4px; border-radius: 3px;">$1</mark>');
        });
    });
    <?php endif; ?>
</script>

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

