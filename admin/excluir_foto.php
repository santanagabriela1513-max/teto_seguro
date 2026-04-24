<?php
require 'config.php';

if(isset($_POST['idfoto'])){
    $idfoto = (int)$_POST['idfoto'];
    
    
    $sql = $db->prepare("SELECT arquivo FROM fotos_imovel WHERE idfoto = ?");
    $sql->execute([$idfoto]);
    $foto = $sql->fetch(PDO::FETCH_ASSOC);
    
    if($foto){
        $caminho = "img/" . $foto['arquivo'];
        if(file_exists($caminho)){
            unlink($caminho); 
        }
        
       
        $db->prepare("DELETE FROM fotos_imovel WHERE idfoto = ?")->execute([$idfoto]);
        echo "sucesso";
    }
}
?>