<?php
 
require 'config.php';


$foto = "";
$foto_temp = "";
$destino = "";
$cardapio = "";
 
if ($_FILES['file_foto']['size'] != 0) {

 
    
    $foto = $_FILES['file_foto']['name'];
    $foto = str_replace(" ", "", $foto);
 
    $foto_temp = $_FILES['file_foto']['tmp_name'];
    $destino = "img/" . $foto;
    //echo "cardapio ".$cardapio. "<br> Foto ".$foto;
 
}
 
 
 
 
//cadastrar
if (isset($_GET['acao']) && $_GET['acao'] == 'cadastrar') {
    if (move_uploaded_file($foto_temp, $destino)) {
        $insert = $db->prepare("INSERT INTO banner (foto) VALUES (?)");
 
       
        $insert->bindValue(1, $foto);
        $insert->execute();
 
        header("location: pgbanner.php");
    }
}
 
//excluir
 
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
 
    $id = $_GET['id'];
    $foto = $_GET['foto'];
 
    $del = $db->prepare("DELETE FROM banner WHERE idbanner = ?");
    $del->bindValue(1, $id);
    $del->execute();
 
    unlink('img/' . $foto);
 
    header("location: pgbanner.php");
}
//editar
 
if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {
 
    $id = $_GET['id'];
    $fotodb = $_GET['foto'];
 
    if($_FILES['file_foto']['size'] ==0){
       
       
    header("Location: pgbanner.php");

    }else{
        unlink('img/' . $fotodb);

        if (move_uploaded_file($foto_temp, $destino)) {
        $edit = $db->prepare("UPDATE banner SET foto = ? WHERE idbanner =?");
 
       
        $edit->bindValue(1, $foto);
        $edit->bindValue(2, $id);
        $edit->execute();
 
        header("location: pgbanner.php");
    }
    }
 
    // $del = $db->prepare("DELETE FROM banner WHERE idbanner = ?");
    // $del->bindValue(1, $id);
    // $del->execute();
 
    // unlink('img/' . $foto);
 
    // header("location: pgbanner.php");
}