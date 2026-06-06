<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background:#046c54;">
  
  <!-- LOGO DE TU FARMACIA -->
  <a href="index.php" class="brand-link" style="background: #00a884;">
      <img src="../img/LogoFarm.png" 
           alt="Logo"
           class="brand-image img-circle elevation-3"
           style="opacity: .9">
      <span class="brand-text font-weight-light" style="color:white;">Farmacia SVB</span>
  </a>

  <div class="sidebar">

    <!-- Info del Usuario -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="https://via.placeholder.com/160" class="img-circle elevation-2">
      </div>
      <div class="info">
        <a class="d-block"><?php echo htmlspecialchars($_SESSION['usuario']); ?></a>
      </div>
    </div>

    <!-- Menú -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column">

        <li class="nav-item">
          <a href="../pages/home.php" class="nav-link">
            <i class="nav-icon fas fa-home"></i>
            <p>Inicio</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="productos.php" class="nav-link">
            <i class="nav-icon fas fa-pills"></i>
            <p>Productos</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="usuarios.php" class="nav-link">
            <i class="nav-icon fas fa-users"></i>
            <p>Usuarios</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="ofertas.php" class="nav-link">
            <i class="nav-icon fas fa-tags"></i>
            <p>Ofertas</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="pedidos.php" class="nav-link">
            <i class="nav-icon fas fa-shopping-cart"></i>
            <p>Pedidos</p>
          </a>
        </li>

        <li class="nav-item">
          <a href="../logout.php" class="nav-link text-danger">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Cerrar Sesión</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>

</aside>
