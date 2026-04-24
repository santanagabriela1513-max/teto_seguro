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
    <title>Painel Teto Seguro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/pgimovel.css">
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
                    <a class="nav-link <?php echo (!isset($_GET['status_nav']) || $_GET['status_nav'] == '') ? 'active' : ''; ?>" href="pgimovel.php"><i class="bi bi-card-list"></i> Todos os Anúncios</a>
                </li>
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
                <h1 class="h2">
                    <?php 
                    if(isset($_GET['status_nav']) && $_GET['status_nav'] == 'Vendido') echo "Imóveis Vendidos";
                    elseif(isset($_GET['status_nav']) && $_GET['status_nav'] == 'Alugado') echo "Imóveis Alugados";
                    else echo "Gerenciar Anúncios";
                    ?>
                </h1>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalcadastro"><i class="bi bi-plus-circle"></i> Novo Imóvel</button>
            </div>

            <div class="card shadow-sm border-0 mb-4 p-3 bg-white">
                <form method="GET" action="pgimovel.php" class="row g-2 align-items-center">
                    <?php if(isset($_GET['status_nav'])): ?>
                        <input type="hidden" name="status_nav" value="<?php echo $_GET['status_nav']; ?>">
                    <?php endif; ?>
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search text-primary"></i></span>
                            <input type="text" name="busca" class="form-control" placeholder="Buscar título, cidade ou Cód (TS-1)..." value="<?php echo isset($_GET['busca']) ? htmlspecialchars($_GET['busca']) : ''; ?>">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="filtro_negocio" class="form-select">
                            <option value="">Negócio (Todos)</option>
                            <option value="Venda" <?php echo (isset($_GET['filtro_negocio']) && $_GET['filtro_negocio'] == 'Venda') ? 'selected' : ''; ?>>Venda</option>
                            <option value="Aluguel" <?php echo (isset($_GET['filtro_negocio']) && $_GET['filtro_negocio'] == 'Aluguel') ? 'selected' : ''; ?>>Aluguel</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="filtro_categoria" class="form-select">
                            <option value="">Categoria (Todas)</option>
                            <?php 
                            $cats_filtro = $db->query("SELECT * FROM categorias"); 
                            while($cf = $cats_filtro->fetch()){ 
                                $selecionado = (isset($_GET['filtro_categoria']) && $_GET['filtro_categoria'] == $cf['idcategoria']) ? 'selected' : '';
                                echo "<option value='{$cf['idcategoria']}' $selecionado>{$cf['categoria']}</option>"; 
                            } 
                            ?>
                        </select>
                    </div>
                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Filtrar</button>
                        <a href="pgimovel.php<?php echo isset($_GET['status_nav']) ? '?status_nav='.$_GET['status_nav'] : ''; ?>" class="btn btn-outline-secondary" title="Limpar Filtros"><i class="bi bi-eraser"></i></a>
                    </div>
                </form>
            </div>

            <div class="card shadow-sm border-0">
                <table class="table table-hover mb-0">
                    <thead class="header-table">
                        <tr>
                            <th>ID</th><th>Imagem</th><th>Título / Localização</th><th>Info</th><th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $where = "WHERE 1=1";
                        $params = [];
                        if(!empty($_GET['status_nav'])){
                            $where .= " AND i.status = ?";
                            $params[] = $_GET['status_nav'];
                        } else {
                            $where .= " AND i.status != 'Vendido'";
                        }
                        if(!empty($_GET['busca'])){
                            $busca = trim($_GET['busca']);
                            $busca_id = str_ireplace('ts-', '', $busca);
                            if(is_numeric($busca_id)){
                                $where .= " AND (i.idimovel = ? OR i.titulo LIKE ? OR i.localizacao LIKE ?)";
                                $params[] = $busca_id;
                                $params[] = "%".$busca."%";
                                $params[] = "%".$busca."%";
                            } else {
                                $where .= " AND (i.titulo LIKE ? OR i.localizacao LIKE ?)";
                                $params[] = "%".$busca."%";
                                $params[] = "%".$busca."%";
                            }
                        }
                        if(!empty($_GET['filtro_negocio'])){
                            $where .= " AND i.negocio = ?";
                            $params[] = $_GET['filtro_negocio'];
                        }
                        if(!empty($_GET['filtro_categoria'])){
                            $where .= " AND i.idcategoria = ?";
                            $params[] = $_GET['filtro_categoria'];
                        }
                        $query_final = "SELECT i.*, c.categoria FROM imoveis i INNER JOIN categorias c ON i.idcategoria = c.idcategoria $where ORDER BY i.idimovel DESC";
                        $lista = $db->prepare($query_final);
                        $lista->execute($params);
                        if($lista->rowCount() == 0){
                            echo '<tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-search fs-1 d-block mb-3"></i> Nenhum imóvel encontrado.</td></tr>';
                        }
                        while ($linha = $lista->fetch(PDO::FETCH_ASSOC)) {
                            $cor_status = 'bg-success'; 
                            if($linha['status'] == 'Vendido') $cor_status = 'bg-danger';
                            elseif($linha['status'] == 'Alugado') $cor_status = 'bg-info text-dark';
                            elseif($linha['status'] == 'Em Breve') $cor_status = 'bg-warning text-dark';
                            
                            $badge_destaque = (isset($linha['destaque']) && $linha['destaque'] == 'Sim') ? '<span class="badge bg-warning text-dark ms-1" style="font-size: 0.6rem;"><i class="bi bi-star-fill"></i> Destaque</span>' : '';
                        ?>
                        <tr class="align-middle">
                            <td>TS-<?php echo $linha['idimovel'] ?></td>
                            <td><img src="img/<?php echo $linha['foto'] ?>" width="70" style="height: 50px; object-fit: cover;" class="rounded shadow-sm"></td>
                            <td>
                                <strong><?php echo $linha['titulo'] ?></strong>
                                <span class="badge bg-primary ms-1" style="font-size: 0.6rem;"><?php echo $linha['negocio']; ?></span>
                                <span class="badge bg-secondary" style="font-size: 0.6rem;"><?php echo $linha['categoria']; ?></span>
                                <span class="badge <?php echo $cor_status; ?>" style="font-size: 0.6rem;"><?php echo $linha['status']; ?></span>
                                <?php echo $badge_destaque; ?>
                                <br>
                                <small class="text-muted"><i class="bi bi-geo-alt"></i> <?php echo $linha['localizacao']; ?></small><br>
                                <span class="text-success fw-bold">R$ <?php echo $linha['valor'] ?></span>
                            </td>
                            <td>
                                <small>
                                    <i class="bi bi-door-open"></i> <?php echo $linha['quartos'] ?> | 
                                    <i class="bi bi-droplet"></i> <?php echo $linha['banheiros'] ?> | 
                                    <i class="bi bi-car-front"></i> <?php echo $linha['vagas'] ?> | 
                                    <?php echo $linha['metragem'] ?>m²
                                </small>
                            </td>
                            <td>
                                <button class="btn btn-sm text-primary" data-bs-toggle="modal" data-bs-target="#modaleditar<?php echo $linha['idimovel']; ?>"><i class="bi bi-pencil-square"></i></button>
                                <a href="opimovel.php?acao=excluir&id=<?php echo $linha['idimovel']; ?>&foto=<?php echo $linha['foto']; ?>" class="btn btn-sm text-danger" onclick="return confirm('Tem certeza que deseja excluir?')"><i class="bi bi-trash"></i></a>
                                
                                <div class="modal fade text-start" id="modaleditar<?php echo $linha['idimovel']; ?>" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <form class="modal-content" action="opimovel.php?acao=editar&id=<?php echo $linha['idimovel']; ?>" method="post" enctype="multipart/form-data">
                                            <div class="modal-header">
                                                <h5 class="fw-bold text-dark">Editar Imóvel TS-<?php echo $linha['idimovel']; ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-dark">
                                                <div class="row mb-3">
                                                    <div class="col-md-6"><label>Título</label><input type="text" name="txt_imovel" class="form-control" value="<?php echo htmlspecialchars($linha['titulo']); ?>"></div>
                                                    <div class="col-md-6"><label>Valor (R$)</label><input type="text" name="txt_valor" class="form-control" value="<?php echo htmlspecialchars($linha['valor']); ?>"></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-12"><label>Localização (Cidade/Bairro)</label><input type="text" name="txt_localizacao" class="form-control" value="<?php echo htmlspecialchars($linha['localizacao']); ?>"></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-3">
                                                        <label class="form-label">Negócio</label>
                                                        <select name="txt_negocio" class="form-select">
                                                            <option value="Venda" <?php if($linha['negocio']=='Venda') echo 'selected';?>>Venda</option>
                                                            <option value="Aluguel" <?php if($linha['negocio']=='Aluguel') echo 'selected';?>>Aluguel</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Categoria</label>
                                                        <select name="txt_categoria" class="form-select">
                                                            <?php 
                                                            $cats_edit = $db->query("SELECT * FROM categorias"); 
                                                            while($ce = $cats_edit->fetch()){ 
                                                                $selecionado = ($ce['idcategoria'] == $linha['idcategoria']) ? 'selected' : '';
                                                                echo "<option value='{$ce['idcategoria']}' $selecionado>{$ce['categoria']}</option>"; 
                                                            } 
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Status</label>
                                                        <select name="txt_status" class="form-select">
                                                            <option value="Disponível" <?php if($linha['status']=='Disponível') echo 'selected';?>>Disponível</option>
                                                            <option value="Alugado" <?php if($linha['status']=='Alugado') echo 'selected';?>>Alugado</option>
                                                            <option value="Vendido" <?php if($linha['status']=='Vendido') echo 'selected';?>>Vendido</option>
                                                            <option value="Em Breve" <?php if($linha['status']=='Em Breve') echo 'selected';?>>Em Breve</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="fw-bold text-warning"><i class="bi bi-star-fill"></i> Destaque?</label>
                                                        <select name="txt_destaque" class="form-select border-warning">
                                                            <option value="Não" <?php if(isset($linha['destaque']) && $linha['destaque']=='Não') echo 'selected';?>>Não</option>
                                                            <option value="Sim" <?php if(isset($linha['destaque']) && $linha['destaque']=='Sim') echo 'selected';?>>Sim (Capa)</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row mb-3 text-center">
                                                    <div class="col-4"><label>Quarto</label><input type="number" name="txt_quartos" class="form-control" value="<?php echo $linha['quartos']; ?>"></div>
                                                    <div class="col-4"><label>Banheiro</label><input type="number" name="txt_banheiros" class="form-control" value="<?php echo $linha['banheiros']; ?>"></div>
                                                    <div class="col-4"><label>Vaga</label><input type="number" name="txt_vagas" class="form-control" value="<?php echo $linha['vagas']; ?>"></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-12"><label>Metragem (m²)</label><input type="number" name="txt_metragem" class="form-control" value="<?php echo $linha['metragem']; ?>"></div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-12">
                                                        <label>Descrição Completa</label>
                                                        <textarea name="txt_descricao" class="form-control" rows="4"><?php echo isset($linha['descricao']) ? htmlspecialchars($linha['descricao']) : ''; ?></textarea>
                                                    </div>
                                                </div>
                                                
                                                <?php
                                                $sql_fotos_edit = $db->prepare('SELECT * FROM fotos_imovel WHERE idimovel = ?');
                                                $sql_fotos_edit->execute([$linha['idimovel']]);
                                                $fotos_galeria = $sql_fotos_edit->fetchAll(PDO::FETCH_ASSOC);
                                                if(count($fotos_galeria) > 0){
                                                    echo '<div class="row mb-3"><div class="col-md-12"><label class="fw-bold mb-2">Fotos Atuais da Galeria</label><div class="d-flex flex-wrap gap-3 p-3 bg-light border rounded">';
                                                    foreach($fotos_galeria as $f){
                                                        echo '<div class="position-relative" id="foto_box_'.$f['idfoto'].'">';
                                                        echo '<img src="img/'.$f['arquivo'].'" style="width: 80px; height: 80px; object-fit: cover;" class="rounded border shadow-sm">';
                                                        echo '<button type="button" class="btn btn-danger btn-excluir-foto position-absolute top-0 end-0" onclick="excluirFoto('.$f['idfoto'].')"><i class="bi bi-x"></i></button>';
                                                        echo '</div>';
                                                    }
                                                    echo '</div></div></div>';
                                                }
                                                ?>

                                                <div class="row mb-3 align-items-end">
                                                    <div class="col-md-6">
                                                        <div class="d-flex align-items-center gap-3 mb-2">
                                                            <div class="position-relative" id="capa_box_<?php echo $linha['idimovel']; ?>">
                                                                <?php if(!empty($linha['foto'])): ?>
                                                                    <img src="img/<?php echo $linha['foto']; ?>" style="width: 70px; height: 70px; object-fit: cover;" class="rounded border shadow-sm">
                                                                    <button type="button" class="btn btn-danger btn-excluir-foto position-absolute top-0 end-0" onclick="excluirFotoCapa(<?php echo $linha['idimovel']; ?>, '<?php echo $linha['foto']; ?>')"><i class="bi bi-x"></i></button>
                                                                <?php else: ?>
                                                                    <div class="bg-light border rounded d-flex align-items-center justify-content-center text-muted" style="width: 70px; height: 70px; font-size: 0.7rem;">Sem Capa</div>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div>
                                                                <label class="fw-bold mb-0">Capa Atual</label>
                                                                <div class="small text-muted">Mude ou remova no 'X'</div>
                                                            </div>
                                                        </div>
                                                        <input type="file" name="file_foto" class="form-control">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="fw-bold mb-1">Novas Fotos (Galeria)</label>
                                                        <input type="file" name="galeria[]" class="form-control" multiple accept="image/*">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light shadow-sm">
                                                <button type="submit" class="btn btn-submit w-100 py-2">SALVAR ALTERAÇÕES</button>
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

<div class="modal fade" id="modalcadastro" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" action="opimovel.php?acao=cadastrar" method="post" enctype="multipart/form-data">
            <div class="modal-header"><h5 class="fw-bold">Novo Imóvel</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body text-start">
                <div class="row mb-3">
                    <div class="col-md-6"><label>Título</label><input type="text" name="txt_imovel" class="form-control" required></div>
                    <div class="col-md-6"><label>Valor (R$)</label><input type="text" name="txt_valor" class="form-control" placeholder="" required></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12"><label class="form-label">Localização (Cidade/Bairro)</label><input type="text" name="txt_localizacao" class="form-control" required></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label class="form-label">Negócio</label>
                        <select name="txt_negocio" class="form-select">
                            <option value="Venda">Venda</option>
                            <option value="Aluguel">Aluguel</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Categoria</label>
                        <select name="txt_categoria" id="select_categoria" class="form-select" onchange="ajustarCampos(this.options[this.selectedIndex].text)">
                            <?php $cats = $db->query("SELECT * FROM categorias"); while($c = $cats->fetch()){ echo "<option value='{$c['idcategoria']}'>{$c['categoria']}</option>"; } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select name="txt_status" class="form-select">
                            <option value="Disponível" selected>Disponível</option>
                            <option value="Alugado">Alugado</option>
                            <option value="Vendido">Vendido</option>
                            <option value="Em Breve">Em Breve</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="fw-bold text-warning"><i class="bi bi-star-fill"></i> Destaque?</label>
                        <select name="txt_destaque" class="form-select border-warning">
                            <option value="Não">Não</option>
                            <option value="Sim">Sim (Capa)</option>
                        </select>
                    </div>
                </div>
                <div id="campos_construcao" class="row mb-3 text-center">
                    <div class="col-4"><label class="form-label">Quarto</label><input type="number" name="txt_quartos" class="form-control" value="0"></div>
                    <div class="col-4"><label class="form-label">Banheiro</label><input type="number" name="txt_banheiros" class="form-control" value="0"></div>
                    <div class="col-4"><label class="form-label">Vaga</label><input type="number" name="txt_vagas" class="form-control" value="0"></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12"><label class="form-label">Metragem (m²)</label><input type="number" name="txt_metragem" class="form-control" required></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-12"><label class="form-label">Descrição Completa</label><textarea name="txt_descricao" class="form-control" rows="4"></textarea></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6"><label class="fw-bold">Foto de Capa</label><input type="file" name="file_foto" class="form-control" required></div>
                    <div class="col-md-6"><label class="fw-bold">Galeria</label><input type="file" name="galeria[]" class="form-control" multiple accept="image/*"></div>
                </div>
            </div> 
            <div class="modal-footer bg-light shadow-sm"><button type="submit" class="btn btn-primary w-100 fw-bold py-2">CADASTRAR IMÓVEL</button></div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="bloqueio.js"></script>
<script src="pgimovel.js"></script>
</body>
</html>