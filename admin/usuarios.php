<?php
session_start();
if(!isset($_SESSION['logado'])){
    header("Location: login.php");
    exit;
}

// Bloqueio do botão voltar do navegador
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require 'config.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários | Teto Seguro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/usuario.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 d-none d-md-block sidebar p-3 text-center">
            <h4 class="text-primary mb-4 fw-bold"><i class="bi bi-house-door-fill"></i> Teto Seguro</h4>
            <ul class="nav flex-column text-start">
                <li class="nav-item">
                    <a class="nav-link" href="index.php"><i class="bi bi-grid"></i> Visão Geral</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pgimovel.php"><i class="bi bi-card-list"></i> Anúncios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['status_nav']) && $_GET['status_nav'] == 'Vendido') ? 'active' : ''; ?>" href="pgimovel.php?status_nav=Vendido"><i class="bi bi-check-circle text-danger"></i> Imóveis Vendidos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (isset($_GET['status_nav']) && $_GET['status_nav'] == 'Alugado') ? 'active' : ''; ?>" href="pgimovel.php?status_nav=Alugado"><i class="bi bi-key text-info"></i> Imóveis Alugados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="usuarios.php"><i class="bi bi-people"></i> Gerenciar Usuários</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-primary" href="../index.php" target="_blank">
                        <i class="bi bi-box-arrow-up-right"></i> Ver Site
                    </a>
                </li>
                <li class="nav-item mt-5">
                    <a class="nav-link text-danger" href="sair.php"><i class="bi bi-box-arrow-left"></i> Sair</a>
                </li>
            </ul>
        </nav>

        <main class="col-md-10 px-md-4 py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h2">Gerenciar Acessos</h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalNovoUsuario">
                    <i class="bi bi-person-plus"></i> Novo Usuário
                </button>
            </div>

            <div class="card shadow-sm border-0">
                <table class="table table-hover mb-0">
                    <thead class="header-table">
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Login</th>
                            <th>Nível</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $usuarios = $db->query("SELECT * FROM usuarios ORDER BY id_usuario ASC");
                        while($u = $usuarios->fetch()){
                            $badge = ($u['nivel'] == 'admin') ? 'bg-primary' : 'bg-secondary';
                        ?>
                        <tr class="align-middle">
                            <td>#<?php echo $u['id_usuario']; ?></td>
                            <td><strong><?php echo $u['nome']; ?></strong></td>
                            <td><?php echo $u['login']; ?></td>
                            <td><span class="badge <?php echo $badge; ?>"><?php echo strtoupper($u['nivel']); ?></span></td>
                            <td>
                                <button class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $u['id_usuario']; ?>">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <?php if($u['id_usuario'] != 1): ?>
                                    <a href="opusuarios.php?acao=excluir&id=<?php echo $u['id_usuario']; ?>" 
                                       class="btn btn-sm text-danger" 
                                       onclick="return confirm('Tem certeza que deseja excluir este acesso?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted ms-2" title="Admin Master Protegido">
                                        <i class="bi bi-shield-lock-fill"></i>
                                    </span>
                                <?php endif; ?>
                                
                                <div class="modal fade" id="modalEdit<?php echo $u['id_usuario']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog text-start">
                                        <form class="modal-content" action="opusuarios.php?acao=editar&id=<?php echo $u['id_usuario']; ?>" method="post">
                                            <div class="modal-header">
                                                <h5 class="fw-bold">Editar Usuário #<?php echo $u['id_usuario']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-dark">
                                                <div class="mb-3">
                                                    <label class="fw-bold">Nome Completo</label>
                                                    <input type="text" name="txt_nome" class="form-control" value="<?php echo $u['nome']; ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold">Login (Usuário)</label>
                                                    <input type="text" name="txt_login" class="form-control" value="<?php echo $u['login']; ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold">Nova Senha</label>
                                                    <input type="password" name="txt_senha" class="form-control" placeholder="Deixe em branco para manter a atual">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="fw-bold">Nível de Acesso</label>
                                                    <select name="txt_nivel" class="form-select" <?php echo ($u['id_usuario'] == 1) ? 'disabled' : ''; ?>>
                                                        <option value="admin" <?php echo ($u['nivel'] == 'admin') ? 'selected' : ''; ?>>Administrador</option>
                                                        <option value="colaborador" <?php echo ($u['nivel'] == 'colaborador') ? 'selected' : ''; ?>>Colaborador</option>
                                                    </select>
                                                    <?php if($u['id_usuario'] == 1): ?>
                                                        <input type="hidden" name="txt_nivel" value="admin">
                                                        <small class="text-muted">O nível do Admin Master não pode ser alterado.</small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary w-100 fw-bold">SALVAR ALTERAÇÕES</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="modalNovoUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" action="opusuarios.php?acao=cadastrar" method="post">
            <div class="modal-header">
                <h5 class="fw-bold">Cadastrar Novo Acesso</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-start text-dark">
                <div class="mb-3">
                    <label class="fw-bold">Nome Completo</label>
                    <input type="text" name="txt_nome" class="form-control" placeholder="" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Login</label>
                    <input type="text" name="txt_login" class="form-control" placeholder="Ex: joao.teto" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Senha</label>
                    <input type="password" name="txt_senha" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Nível de Acesso</label>
                    <select name="txt_nivel" class="form-select">
                        <option value="admin">Administrador (Acesso Total)</option>
                        <option value="colaborador">Colaborador (Limitado)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary w-100 fw-bold">CADASTRAR USUÁRIO</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="bloqueio.js"></script>
</body>
</html>