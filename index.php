<?php 
require 'admin/config.php'; 

$conf_sql = $db->query("SELECT * FROM configuracoes WHERE id = 1");
$conf = $conf_sql->fetch();

$where = "WHERE i.status NOT IN ('Vendido', 'Alugado')";
$params = [];

if(!empty($_GET['tipo'])){
    $where .= " AND i.idcategoria = ?";
    $params[] = $_GET['tipo'];
}
if(!empty($_GET['cidade'])){
    $where .= " AND i.cidade LIKE ?";
    $params[] = "%".$_GET['cidade']."%";
}

if(!empty($_GET['quartos'])){
    $where .= " AND i.quartos >= ?";
    $params[] = $_GET['quartos'];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teto Seguro | Imobiliária em Registro</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/home.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold" href="index.php">
                <i class="bi bi-house-door-fill me-2 text-primary"></i> TETO SEGURO
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto text-uppercase small fw-bold">
                    <li class="nav-item"><a class="nav-link" href="index.php">Início</a></li>
                    <?php 
                    $menu_cat = $db->query("SELECT * FROM categorias LIMIT 4");
                    while($m = $menu_cat->fetch()){
                        echo "<li class='nav-item'><a class='nav-link' href='index.php?tipo={$m['idcategoria']}#imoveis'>{$m['categoria']}</a></li>";
                    }
                    ?>
                    <li class="nav-item"><a class="nav-link" href="#">Sobre Nós</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4 mb-4">
        <div class="row gx-4">
            
            <div class="col-lg-8 mb-4 mb-lg-0">
                <div class="card hero border-0 rounded-4 overflow-hidden position-relative shadow-sm" style="height: 340px; background-color: #0d1440;">
                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(to right, rgba(13, 20, 64, 0.95), rgba(13, 20, 64, 0.3)); z-index: 1;"></div>
                    <div class="card-body d-flex flex-column justify-content-center align-items-start p-5 position-relative text-white h-100" style="z-index: 2;">
                        <h1 class="fw-bold text-uppercase mb-3" style="font-size: 2.2rem; line-height: 1.2;">Conectando famílias<br>ao seu primeiro imóvel</h1>
                        <p class="lead mb-4 fs-6" style="max-width: 80%;">Segurança jurídica e a maior carteira de imóveis da região.</p>
                        <a href="#imoveis" class="btn btn-primary shadow fw-bold px-4 py-2" style="border-radius: 8px;">VER OPORTUNIDADES</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="d-flex justify-content-between align-items-end mb-2">
                    <h5 class="fw-bold mb-0" style="color: #0d1440;"><i class="bi bi-star-fill text-warning me-1"></i> Destaques</h5>
                </div>
                
                <div id="carrosselDestaques" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner rounded-4 overflow-hidden shadow-sm" style="height: 310px; background-color: #f8f9fa;">
                        
                        <?php
                        // Puxa do banco APENAS os imóveis marcados como destaque no painel
                        $destaques = $db->query("SELECT * FROM imoveis WHERE destaque = 'Sim' AND status != 'Vendido' ORDER BY idimovel DESC LIMIT 5");
                        $active = 'active'; 
                        
                        if($destaques->rowCount() > 0):
                            while($d = $destaques->fetch()):
                        ?>
                            <div class="carousel-item <?php echo $active; ?> h-100">
                                <div class="card text-white border-0 h-100 position-relative">
                                    <img src="admin/img/<?php echo $d['foto']; ?>" class="w-100 h-100" style="object-fit: cover;" alt="...">
                                    
                                    <div class="card-img-overlay d-flex flex-column justify-content-end p-4" style="background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.6) 40%, transparent 100%);">
                                        
                                        <div class="mb-2">
                                            <span class="badge bg-primary px-3 py-2 rounded-pill shadow" style="font-size: 0.75rem; letter-spacing: 1px;"><?php echo mb_strtoupper($d['negocio']); ?></span>
                                        </div>
                                        
                                        <h5 class="card-title fw-bold text-truncate mb-1 text-white" style="text-shadow: 1px 1px 3px rgba(0,0,0,0.8);"><?php echo $d['titulo']; ?></h5>
                                        
                                        <p class="card-text text-success fw-bolder mb-1" style="font-size: 1.3rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.9);">
                                            R$ <?php echo $d['valor']; ?>
                                        </p>
                                        
                                        <small class="text-light opacity-75" style="font-size: 0.8rem;">
                                            <i class="bi bi-geo-alt-fill text-danger me-1"></i><?php echo $d['localizacao']; ?>
                                        </small>
                                    </div>
                                    <a href="detalhes.php?id=<?php echo $d['idimovel']; ?>" class="stretched-link"></a>
                                </div>
                            </div>
                        <?php 
                            $active = ''; 
                            endwhile; 
                        else:
                        ?>
                            <div class="carousel-item active h-100 bg-light d-flex flex-column align-items-center justify-content-center text-muted">
                                <i class="bi bi-house-x display-4 mb-2 opacity-50"></i>
                                <p class="fw-bold mb-0">Nenhum destaque</p>
                            </div>
                        <?php endif; ?>

                    </div>
                    
                    <?php if(isset($destaques) && $destaques->rowCount() > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carrosselDestaques" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Anterior</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carrosselDestaques" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Próximo</span>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>

    <div class="container">
        <div class="search-bar shadow bg-white p-4 rounded-4" style="margin-top: -20px; position: relative; z-index: 10;">
            <form method="GET" action="index.php#imoveis" class="row g-3 align-items-end text-start">
                <div class="col-md-3">
                    <label class="fw-bold mb-1 small text-dark">Tipo de Imóvel</label>
                    <select name="tipo" class="form-select bg-light">
                        <option value="">Todos os tipos</option>
                        <?php 
                        $c_list = $db->query("SELECT * FROM categorias");
                        while($c = $c_list->fetch()){
                            $sel = (isset($_GET['tipo']) && $_GET['tipo'] == $c['idcategoria']) ? 'selected' : '';
                            echo "<option value='{$c['idcategoria']}' $sel>{$c['categoria']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold mb-1 small text-dark">Cidade</label>
                    <select name="cidade" class="form-select bg-light">
                        <option value="">Todas as cidades</option>
                        <?php 
                        $cid_list = $db->query("SELECT DISTINCT localizacao FROM imoveis");
                        while($cid = $cid_list->fetch()){
                            $sel = (isset($_GET['cidade']) && $_GET['cidade'] == $cid['localizacao']) ? 'selected' : '';
                            echo "<option value='{$cid['localizacao']}' $sel>{$cid['localizacao']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="fw-bold mb-1 small text-dark">Quartos</label>
                    <select name="quartos" class="form-select bg-light">
                        <option value="">Qualquer quantidade</option>
                        <option value="1">1+ Quarto</option>
                        <option value="2">2+ Quartos</option>
                        <option value="3">3+ Quartos</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn w-100 py-2 shadow-sm" style="background:#0d1440; color:white; border-radius:8px; font-weight:bold;">BUSCAR IMÓVEIS</button>
                </div>
            </form>
        </div>
    </div>

    <div class="container my-5 pt-4" id="imoveis">
        <h3 class="fw-bold text-uppercase mb-4" style="font-size: 1.2rem; color: #0d1440;">
            <?php echo (isset($_GET['tipo']) || isset($_GET['cidade'])) ? 'Resultados da Busca' : 'Oportunidades Recentes'; ?>
        </h3>

        <div class="row">
            <?php
            $query = "SELECT i.*, c.categoria FROM imoveis i 
                      INNER JOIN categorias c ON i.idcategoria = c.idcategoria 
                      $where ORDER BY i.idimovel DESC";
            $sql = $db->prepare($query);
            $sql->execute($params);
            
            while($imovel = $sql->fetch()){
                $status_classe = 'status-disponivel'; 
                if(mb_strtolower($imovel['status']) == 'vendido') $status_classe = 'status-vendido'; 
                elseif(mb_strtolower($imovel['status']) == 'alugado') $status_classe = 'status-alugado';
                elseif(mb_strtolower($imovel['status']) == 'em breve') $status_classe = 'status-embreve';
            ?>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="card card-imovel h-100 shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
                    <div class="position-relative">
                        <div class="badge <?php echo $status_classe; ?> position-absolute top-0 start-0 m-2 px-3 py-1 text-white rounded-pill small fw-bold">
                            <?php echo $imovel['status']; ?>
                        </div>
                        <img src="admin/img/<?php echo $imovel['foto']; ?>" class="w-100" style="height: 200px; object-fit: cover;">
                        <div class="price-banner position-absolute bottom-0 start-0 w-100 text-white p-2 fw-bold" style="background: rgba(0,0,0,0.7); font-size: 0.9rem;">
                            <?php echo $imovel['negocio']; ?>: R$ <?php echo $imovel['valor']; ?>
                            <?php 
                            if($imovel['negocio'] == 'Aluguel') {
                             echo '<small class="text-light fs-6 fw-normal"> /mês</small>'; 
                            }
                            ?>
                        </div>
                    </div>
                    <div class="card-body d-flex flex-column text-start">
                        <h6 class="fw-bold mb-1 text-dark text-uppercase" style="font-size: 14px;"><?php echo $imovel['titulo']; ?></h6>
                        <p class="text-muted small mb-3"><i class="bi bi-geo-alt"></i> <?php echo $imovel['localizacao']; ?></p>
                        
                        <div class="info-tech d-flex justify-content-between pt-2 mb-3 border-top mt-auto text-muted" style="font-size: 11px; font-weight: 600;">
                            <span><i class="bi bi-arrows-fullscreen text-primary"></i> <?php echo $imovel['metragem']; ?>m²</span>
                            
                            <?php if(mb_strtolower($imovel['categoria']) != 'terrenos' && mb_strtolower($imovel['categoria']) != 'terreno'): ?>
                                <span><i class="bi bi-door-open text-primary"></i> <?php echo $imovel['quartos']; ?> QTO</span>
                                <span><i class="bi bi-droplet text-primary"></i> <?php echo $imovel['banheiros']; ?> WC</span>
                                <span><i class="bi bi-car-front text-primary"></i> <?php echo $imovel['vagas']; ?> VG</span>
                            <?php else: ?>
                                <span>ÁREA PARA CONSTRUIR</span>
                            <?php endif; ?>
                        </div>
                        <a href="detalhes.php?id=<?php echo $imovel['idimovel']; ?>" class="btn btn-outline-dark w-100 fw-bold">VER DETALHES</a>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>

    <section class="py-5 bg-light border-top border-bottom">
        <div class="container text-center">
            <h6 class="text-muted mb-4 fw-bold">PARCEIROS EM FINANCIAMENTO</h6>
            <div class="row align-items-center justify-content-center g-4">
                <div class="col-4 col-md-2"><img src="assets/img/bancos/caixa.png" class="img-fluid grayscale" style="max-height: 35px; opacity: 0.6;"></div>
                <div class="col-4 col-md-2"><img src="assets/img/bancos/itau.png" class="img-fluid grayscale" style="max-height: 60px; opacity: 0.6;"></div>
                <div class="col-4 col-md-2"><img src="assets/img/bancos/bradesco.png" class="img-fluid grayscale" style="max-height: 40px; opacity: 0.6;"></div>
                <div class="col-4 col-md-2"><img src="assets/img/bancos/sicredi.png" class="img-fluid grayscale" style="max-height: 40px; opacity: 0.6;"></div>
            </div>
        </div>
    </section>

    <footer class="py-5 text-white" style="background-color: #0d1440;">
        <div class="container">
            <div class="row text-start">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h5 class="fw-bold mb-3"><i class="bi bi-house-door-fill me-2 text-primary"></i> TETO SEGURO</h5>
                    <p class="text-white-50 small" style="max-width: 400px;">
                        Conectando famílias ao seu primeiro imóvel com segurança jurídica e transparência em Registro e região.
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                <h5 class="fw-bold mb-3 text-uppercase">Contato</h5>
                <ul class="list-unstyled text-white-50 small">
                    <li class="mb-2"><i class="bi bi-telephone-fill me-2"></i> (13) 0000-0000</li>
                    <li class="mb-2"><i class="bi bi-envelope-fill me-2"></i> contato@tetoseguro.com.br</li>
                    <li><i class="bi bi-geo-alt-fill me-2"></i> Registro e Região, SP</li>
                </ul>
            </div>
            </div>
            <hr class="border-secondary mt-4 mb-3" style="opacity: 0.2;">
            <div class="text-center text-white-50 small">
                © 2026 Teto Seguro. Todos os direitos reservados.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>