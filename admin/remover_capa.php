<?php

require 'config.php';

if(isset($_POST['idimovel']) && isset($_POST['arquivo'])){
    $idImovel = (int)$_POST['idimovel'];
    $nomeArquivo = $_POST['arquivo'];

   
    $caminhoFoto = "img/" . $nomeArquivo;

   
    if(!empty($nomeArquivo) && file_exists($caminhoFoto)){
        unlink($caminhoFoto);
    }

   
    $sql = $db->prepare("UPDATE imoveis SET foto = '' WHERE idimovel = ?");
    
    if($sql->execute([$idImovel])){
        echo 'sucesso';
    } else {
        echo 'erro';
    }
}
?>