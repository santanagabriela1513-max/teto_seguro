<nav class="navbar navbar-expand-lg bg-dark navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="/teto_seguro/admin/index.php">
            <i class="bi bi-house-door-fill"></i> Teto Seguro
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="/teto_seguro/admin/index.php">Home</a>
                </li>
                
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        Gerenciar
                    </a>        
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/teto_seguro/admin/pgbanner.php">Banners</a></li>
                        <li><a class="dropdown-item" href="/teto_seguro/admin/pgcategorias.php">Categorias</a></li>
                        <li><a class="dropdown-item" href="/teto_seguro/admin/pgimovel.php">Imóveis</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/teto_seguro/index.php" target="_blank">
                            <i class="bi bi-box-arrow-up-right"></i> Ver Site
                        </a></li>
                    </ul>
                </li>
            </ul>

            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-danger fw-bold" href="/teto_seguro/admin/sair.php">
                        <i class="bi bi-box-arrow-right"></i> Sair
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>