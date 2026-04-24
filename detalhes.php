<?php

require 'admin/config.php'; 


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;


$sql = $db->prepare('SELECT i.*, c.categoria FROM imoveis i INNER JOIN categorias c ON i.idcategoria = c.idcategoria WHERE i.idimovel = ?');
$sql->execute([$id]);
$imovel = $sql->fetch(PDO::FETCH_ASSOC);


if(!$imovel){
    header("Location: index.php");
    exit;
}


$sql_fotos = $db->prepare('SELECT * FROM fotos_imovel WHERE idimovel = ?');
$sql_fotos->execute([$id]);
$galeria = $sql_fotos->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo $imovel['titulo']; ?> em <?php echo $imovel['localizacao']; ?> | Teto Seguro</title>
    <meta name="description" content="<?php echo mb_strimwidth(strip_tags($imovel['descricao']), 0, 160, "..."); ?>">
    
    <meta property="og:title" content="<?php echo $imovel['titulo']; ?> - Teto Seguro">
    <meta property="og:description" content="Confira os detalhes deste imóvel em <?php echo $imovel['localizacao']; ?> por R$ <?php echo $imovel['valor']; ?>">
    <meta property="og:image" content="https://seusite.com.br/admin/img/<?php echo $imovel['foto']; ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .carousel-item img { height: 500px; object-fit: cover; border-radius: 10px; }
        .info-card { background: white; border-radius: 10px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .badge-custom { font-size: 0.9rem; padding: 10px 15px; }
        .btn-whatsapp { background-color: #25D366; color: white; font-weight: bold; border: none; }
        .btn-whatsapp:hover { background-color: #128C7E; color: white; }
        
        /* Efeito de cor nos logos dos bancos */
        .bank-logo { height: 22px; filter: grayscale(100%); opacity: 0.7; transition: 0.3s; }
        .bank-logo:hover { filter: grayscale(0%); opacity: 1; }
        .bank-logo-itau { height: 28px; } /* Itaú precisa ser um pouquinho maior pra alinhar */
        
        /* Estilo para as garantias de aluguel */
        .badge-garantia { font-size: 0.85rem; font-weight: 600; padding: 8px 12px; border: 1px solid #dee2e6; color: #495057; background-color: #fff; border-radius: 8px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4 shadow-sm" style="background-color: #1a237e !important;">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php"><i class="bi bi-house-door-fill"></i> TETO SEGURO</a>
    </div>
</nav>

<div class="container mb-5">
    <div class="mb-3">
        <a href="index.php" class="text-decoration-none text-muted fw-bold small"><i class="bi bi-arrow-left"></i> VOLTAR PARA A LISTA</a>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            
            <div id="carrosselImovel" class="carousel slide shadow-sm rounded" data-bs-ride="carousel">
                <div class="carousel-inner rounded">
                    <div class="carousel-item active">
                        <img src="admin/img/<?php echo $imovel['foto']; ?>" class="d-block w-100" alt="Capa">
                    </div>
                    <?php foreach($galeria as $foto): ?>
                    <div class="carousel-item">
                        <img src="admin/img/<?php echo $foto['arquivo']; ?>" class="d-block w-100" alt="Galeria">
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <?php if(count($galeria) > 0): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#carrosselImovel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carrosselImovel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
                <?php endif; ?>
            </div>
            
            <?php if(!empty($imovel['descricao'])): ?>
            <div class="info-card mt-4">
                <h4 class="fw-bold mb-3"><i class="bi bi-card-text text-primary"></i> Descrição do Imóvel</h4>
                <div class="text-muted" style="line-height: 1.8; white-space: pre-wrap;"><?php echo nl2br($imovel['descricao']); ?></div>
            </div>
            <?php endif; ?>
        </div>

        <div class="col-lg-4">
            <div class="info-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="badge bg-primary badge-custom"><?php echo $imovel['negocio']; ?></span>
                    <span class="badge <?php echo ($imovel['status'] == 'Disponível') ? 'bg-success' : 'bg-secondary'; ?> badge-custom">
                        <?php echo $imovel['status']; ?>
                    </span>
                </div>
                
                <h2 class="fw-bold"><?php echo $imovel['titulo']; ?></h2>
                <p class="text-muted"><i class="bi bi-geo-alt-fill text-danger"></i> <?php echo $imovel['localizacao']; ?></p>
                
                <h3 class="text-success fw-bold my-4">
                    R$ <?php echo $imovel['valor']; ?> 
                    <?php if($imovel['negocio'] == 'Aluguel') echo '<small class="text-muted fs-6">/mês</small>'; ?>
                </h3>
                
                <hr>
                
                <div class="row text-center g-2 my-4">
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <i class="bi bi-arrows-fullscreen text-primary d-block mb-1"></i>
                            <span class="fw-bold small"><?php echo $imovel['metragem']; ?> m²</span>
                        </div>
                    </div>
                    <?php if(mb_strtolower($imovel['categoria']) != 'terrenos' && mb_strtolower($imovel['categoria']) != 'terreno'): ?>
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <i class="bi bi-door-open text-primary d-block mb-1"></i>
                            <span class="fw-bold small"><?php echo $imovel['quartos']; ?> QTO</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <i class="bi bi-droplet text-primary d-block mb-1"></i>
                            <span class="fw-bold small"><?php echo $imovel['banheiros']; ?> WC</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <i class="bi bi-car-front text-primary d-block mb-1"></i>
                            <span class="fw-bold small"><?php echo $imovel['vagas']; ?> VG</span>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light h-100 d-flex align-items-center justify-content-center">
                            <span class="fw-bold small text-uppercase">Área Livre</span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php 
                $msg_zap = urlencode("Olá! Vi o anúncio do imóvel '{$imovel['titulo']}' (Cód: TS-{$imovel['idimovel']}) no site Teto Seguro e gostaria de mais informações.");
                ?>
                <a href="https://wa.me/5511999999999?text=<?php echo $msg_zap; ?>" target="_blank" class="btn btn-whatsapp w-100 py-3 mb-2 rounded-3">
                    <i class="bi bi-whatsapp"></i> TENHO INTERESSE
                </a>
                <p class="text-center text-muted small mb-4" style="font-size: 0.8rem;">
                    <i class="bi bi-person-workspace text-primary"></i> Fale já com um de nossos consultores!
                </p>

                <?php if($imovel['negocio'] == 'Venda'): ?>
                <div class="mt-4 pt-4 border-top">
                    <h6 class="fw-bold text-center mb-3 small"><i class="bi bi-calculator text-primary"></i> SIMULE SEU FINANCIAMENTO</h6>
                    <div class="d-flex justify-content-center align-items-center gap-4 flex-wrap">
                        
                        <a href="https://www8.caixa.gov.br/siopiinternet-web/simulaOperacaoInternet.do?method=inicializarCasoUso" target="_blank" title="Simular na Caixa">
                            <img src="https://logodownload.org/wp-content/uploads/2014/02/caixa-logo-1.png" class="bank-logo" alt="Caixa">
                        </a>
                        
                        <a href="https://www.itau.com.br/creditos-financiamentos/imoveis/simulador/" target="_blank" title="Simular no Itaú">
                            <img src="https://logodownload.org/wp-content/uploads/2014/05/itau-logo-1.png" class="bank-logo bank-logo-itau" alt="Itaú">
                        </a>
                        
                        <a href="https://banco.bradesco/html/classic/produtos-servicos/emprestimo-e-financiamento/encontre-seu-credito/simuladores-imoveis.shtm" target="_blank" title="Simular no Bradesco">
                            <img src="https://logodownload.org/wp-content/uploads/2018/09/bradesco-logo-1.png" class="bank-logo" alt="Bradesco">
                        </a>
                        
                        <a href="https://www.sicredi.com.br/site/credito/para-voce/credito-imobiliario/" target="_blank" title="Simular no Sicredi">
                            <img src="https://logodownload.org/wp-content/uploads/2017/11/sicredi-logo-1.png" class="bank-logo" alt="Sicredi">
                        </a>
                        
                    </div>
                    <p class="small text-muted text-center mt-3 mb-0" style="font-size: 0.75rem;">Clique no banco desejado para simular.</p>
                </div>
                
                <?php elseif($imovel['negocio'] == 'Aluguel'): ?>
                <div class="mt-4 pt-4 border-top">
                    <h6 class="fw-bold text-center mb-3 small"><i class="bi bi-shield-check text-primary"></i> GARANTIAS ACEITAS</h6>
                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <span class="badge-garantia shadow-sm"><i class="bi bi-cash-stack text-success"></i> Caução</span>
                        <span class="badge-garantia shadow-sm"><i class="bi bi-file-earmark-text text-primary"></i> Seguro Fiança</span>
                        <span class="badge-garantia shadow-sm"><i class="bi bi-person-check text-warning"></i> Fiador</span>
                    </div>
                    <p class="small text-muted text-center mt-3 mb-0" style="font-size: 0.75rem;">Consulte as condições pelo WhatsApp.</p>
                </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<footer class="mt-5 py-5 text-white" style="background-color: #1a237e;">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4 mb-md-0">
                <h5 class="fw-bold mb-3 text-uppercase"><i class="bi bi-shield-check-fill me-2"></i> TETO SEGURO</h5>
                <p class="text-white-50 small" style="max-width: 400px;">
                    Conectando famílias ao seu primeiro imóvel. Segurança jurídica e a maior carteira de imóveis da região para você encontrar o seu lar ideal.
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
        
        <hr class="border-secondary mt-4 mb-3" style="opacity: 0.3;">
        
        <div class="row">
            <div class="col-12 text-center text-white-50 small">
                © 2026 Teto Seguro. Todos os direitos reservados.
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>