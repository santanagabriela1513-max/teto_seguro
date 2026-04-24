<?php
session_start();
if(!isset($_SESSION['logado'])){
    header("Location: login.php");
    exit;
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
require 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel Teto Seguro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/indexphp.css">
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar p-0">
            <div class="p-4 text-center">
                <h4 class="text-primary fw-bold"><i class="bi bi-house-door-fill"></i> Teto Seguro</h4>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item"><a class="nav-link active" href="index.php"><i class="bi bi-grid"></i> Visão Geral</a></li>
                <li class="nav-item"><a class="nav-link" href="pgimovel.php"><i class="bi bi-card-list"></i> Meus Anúncios</a></li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['status_nav']) && $_GET['status_nav'] == 'Vendido') ? 'active' : ''; ?>" href="pgimovel.php?status_nav=Vendido"><i class="bi bi-check-circle text-danger"></i> Imóveis Vendidos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['status_nav']) && $_GET['status_nav'] == 'Alugado') ? 'active' : ''; ?>" href="pgimovel.php?status_nav=Alugado"><i class="bi bi-key text-info"></i> Imóveis Alugados</a>
                </li>
                <li class="nav-item">
    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'usuarios.php') ? 'active' : ''; ?>" href="usuarios.php">
        <i class="bi bi-people"></i> Gerenciar Usuários
    </a>
    <li class="nav-item">
    <a class="nav-link text-primary" href="../index.php" target="_blank">
        <i class="bi bi-box-arrow-up-right"></i> Ver Site
    </a>
</li>
</li>
                <li class="nav-item mt-5">
    <a class="nav-link text-danger" href="sair.php">
        <i class="bi bi-box-arrow-left"></i> Sair
    </a>
</li>
                
            </ul>
        </nav>

        <main class="col-md-10 p-4">
            <div class="welcome-card text-center">
                <h1 class="display-4 fw-bold text-dark">Bem-vindo, Funcionário!</h1>
                <p class="lead text-muted">Gestão de imóveis da <strong>Teto Seguro</strong>.</p>
                <div class="mt-4">
                    <i class="bi bi-house-check-fill" style="font-size: 5rem; color: #1a237e;"></i>
                </div>
                <div class="mt-5">
                    <a href="pgimovel.php" class="btn btn-primary btn-lg shadow-sm">
                        <i class="bi bi-house-gear"></i> Ir para Meus Anúncios
                    </a>
                </div>
            </div>
        </main>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="bloqueio.js"></script>

</body>
</html>