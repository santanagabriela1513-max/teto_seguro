<?php
session_start();
require 'config.php';


if(!empty($_POST['usuario']) && !empty($_POST['senha'])){
    $usuario = $_POST['usuario'];
    $senha = $_POST['senha'];

    $sql = $db->prepare("SELECT * FROM usuarios WHERE login = ? AND senha = ?");
    $sql->execute([$usuario, $senha]);

    if($sql->rowCount() > 0){
        $user = $sql->fetch();
        
        
        session_regenerate_id(true);

        
        $_SESSION['logado'] = $user['id_usuario']; 
        
        header("Location: index.php");
        exit;
    } else {
        
        header("Location: login.php?erro=1");
        exit;
    }
} else {
    
    header("Location: login.php");
    exit;
}