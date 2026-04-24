<?php
session_start();
if(!isset($_SESSION['logado'])){
    header("Location: login.php");
    exit;
}
require 'config.php';

if(!empty($_GET['id'])){
    $id = (int)$_GET['id'];

   
    $sql_capa = $db->prepare("SELECT foto FROM imoveis WHERE idimovel = ?");
    $sql_capa->execute([$id]);
    $capa = $sql_capa->fetch();

    if($capa && !empty($capa['foto'])){
        $arquivo_capa = "img/" . $capa['foto'];
        if(file_exists($arquivo_capa)){
            unlink($arquivo_capa); // APAGA A CAPA DA PASTA
        }
    }

    
    $sql_galeria = $db->prepare("SELECT arquivo FROM fotos_imovel WHERE idimovel = ?");
    $sql_galeria->execute([$id]);
    $fotos = $sql_galeria->fetchAll();

    foreach($fotos as $f){
        $arquivo_galeria = "img/" . $f['arquivo'];
        if(file_exists($arquivo_galeria)){
            unlink($arquivo_galeria); 
        }
    }

   
    $db->prepare("DELETE FROM fotos_imovel WHERE idimovel = ?")->execute([$id]);
    $db->prepare("DELETE FROM imoveis WHERE idimovel = ?")->execute([$id]);
}

header("Location: index.php");
exit;