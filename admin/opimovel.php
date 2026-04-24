<?php
session_start();
if(!isset($_SESSION['logado'])){ header("Location: login.php"); exit; }

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require 'config.php';
$acao = isset($_GET['acao']) ? $_GET['acao'] : '';
$id = isset($_GET['id']) ? $_GET['id'] : '';

// CADASTRAR 
if($acao == 'cadastrar'){
    $foto_capa = "";
    if(!empty($_FILES['file_foto']['name'])){
        $foto_capa = time() . "_" . str_replace(" ", "", $_FILES['file_foto']['name']);
        move_uploaded_file($_FILES['file_foto']['tmp_name'], "img/".$foto_capa);
    }

    $quartos = !empty($_POST['txt_quartos']) ? $_POST['txt_quartos'] : 0;
    $banheiros = !empty($_POST['txt_banheiros']) ? $_POST['txt_banheiros'] : 0;
    $vagas = !empty($_POST['txt_vagas']) ? $_POST['txt_vagas'] : 0;
    $metragem = !empty($_POST['txt_metragem']) ? $_POST['txt_metragem'] : 0;
    $descricao = !empty($_POST['txt_descricao']) ? $_POST['txt_descricao'] : '';
    $destaque = !empty($_POST['txt_destaque']) ? $_POST['txt_destaque'] : 'Não';
    $status_imovel = !empty($_POST['txt_status']) ? $_POST['txt_status'] : 'Disponível';

    $sql = $db->prepare("INSERT INTO imoveis (titulo, valor, localizacao, quartos, banheiros, vagas, metragem, foto, idcategoria, status, negocio, descricao, destaque) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $sql->execute([
        $_POST['txt_imovel'], $_POST['txt_valor'], $_POST['txt_localizacao'], 
        $quartos, $banheiros, $vagas, $metragem, $foto_capa, 
        $_POST['txt_categoria'], $status_imovel, $_POST['txt_negocio'], $descricao, $destaque
    ]);

    $id_imovel_novo = $db->lastInsertId();

    if(!empty($_FILES['galeria']['name'][0])){
        $arquivos = $_FILES['galeria'];
        for($i = 0; $i < count($arquivos['name']); $i++){
            if(!empty($arquivos['name'][$i])){
                $nome_final = time() . "_" . str_replace(" ", "", $arquivos['name'][$i]);
                if(move_uploaded_file($arquivos['tmp_name'][$i], "img/".$nome_final)){
                    $db->prepare("INSERT INTO fotos_imovel (idimovel, arquivo) VALUES (?,?)")->execute([$id_imovel_novo, $nome_final]);
                }
            }
        }
    }
    header("Location: pgimovel.php");
    exit;
}

// EDITAR 
if($acao == 'editar'){
    $quartos = !empty($_POST['txt_quartos']) ? $_POST['txt_quartos'] : 0;
    $banheiros = !empty($_POST['txt_banheiros']) ? $_POST['txt_banheiros'] : 0;
    $vagas = !empty($_POST['txt_vagas']) ? $_POST['txt_vagas'] : 0;
    $metragem = !empty($_POST['txt_metragem']) ? $_POST['txt_metragem'] : 0;
    $descricao = !empty($_POST['txt_descricao']) ? $_POST['txt_descricao'] : '';
    $destaque = !empty($_POST['txt_destaque']) ? $_POST['txt_destaque'] : 'Não';

    $sql = $db->prepare("UPDATE imoveis SET titulo=?, valor=?, localizacao=?, negocio=?, status=?, idcategoria=?, quartos=?, banheiros=?, vagas=?, metragem=?, descricao=?, destaque=? WHERE idimovel=?");
    $sql->execute([
        $_POST['txt_imovel'], $_POST['txt_valor'], $_POST['txt_localizacao'], 
        $_POST['txt_negocio'], $_POST['txt_status'], $_POST['txt_categoria'], $quartos, $banheiros, 
        $vagas, $metragem, $descricao, $destaque, $id
    ]);

    if(!empty($_FILES['file_foto']['name'])){
        $foto_capa = time() . "_" . str_replace(" ", "", $_FILES['file_foto']['name']);
        if(move_uploaded_file($_FILES['file_foto']['tmp_name'], "img/".$foto_capa)){
            $db->prepare("UPDATE imoveis SET foto=? WHERE idimovel=?")->execute([$foto_capa, $id]);
        }
    }

    if(!empty($_FILES['galeria']['name'][0])){
        $arquivos = $_FILES['galeria'];
        for($i = 0; $i < count($arquivos['name']); $i++){
            if(!empty($arquivos['name'][$i])){
                $nome_final = time() . "_" . str_replace(" ", "", $arquivos['name'][$i]);
                if(move_uploaded_file($arquivos['tmp_name'][$i], "img/".$nome_final)){
                    $db->prepare("INSERT INTO fotos_imovel (idimovel, arquivo) VALUES (?,?)")->execute([$id, $nome_final]);
                }
            }
        }
    }
    header("Location: pgimovel.php");
    exit;
}

// EXCLUIR 
if ($acao == 'excluir') {
    $sql_capa = $db->prepare("SELECT foto FROM imoveis WHERE idimovel = ?");
    $sql_capa->execute([$id]);
    $imovel = $sql_capa->fetch();

    if ($imovel && !empty($imovel['foto'])) {
        $caminho_capa = "img/" . $imovel['foto'];
        if (file_exists($caminho_capa)) unlink($caminho_capa);
    }

    $sql_galeria = $db->prepare("SELECT arquivo FROM fotos_imovel WHERE idimovel = ?");
    $sql_galeria->execute([$id]);
    $fotos = $sql_galeria->fetchAll();

    foreach ($fotos as $f) {
        $caminho_galeria = "img/" . $f['arquivo'];
        if (file_exists($caminho_galeria)) unlink($caminho_galeria);
    }
    
    $db->prepare("DELETE FROM fotos_imovel WHERE idimovel = ?")->execute([$id]);
    $db->prepare("DELETE FROM imoveis WHERE idimovel = ?")->execute([$id]);

    header("Location: pgimovel.php?msg=excluido");
    exit;
}