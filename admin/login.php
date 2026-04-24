<?php
session_start();

// Se a pessoa JÁ ESTIVER LOGADA, não precisa ver essa tela, joga pro painel:
if(isset($_SESSION['logado'])){
    header("Location: index.php");
    exit;
}

require 'config.php'; 
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Teto Seguro Admin</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="../assets/css/login.css">
</head>
<body>

    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="card card-login p-4">
            <div class="text-center mb-4">
                <h3 class="logo-texto">
                    <i class="bi bi-house-door-fill"></i> TETO SEGURO
                </h3>
                <p class="subtitulo">Painel Administrativo</p>
            </div>

            <form action="logar.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Usuário / Login</label>
                    <div class="input-group">
                        <i class="bi bi-person-fill input-icon"></i>
                        <input type="text" name="usuario" class="form-control" placeholder="Digite seu login" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Senha</label>
                    <div class="input-group">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Entrar no Sistema
                </button>
            </form>

            <?php if(isset($_GET['erro'])): ?>
                <div class="alert alert-danger mt-3 py-2 small text-center fw-bold">
                    <i class="bi bi-exclamation-triangle-fill"></i> Usuário ou senha incorretos!
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>