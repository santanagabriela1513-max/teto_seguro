<?php
require 'config.php';


$nome  = $_POST['txt_nome'] ?? "";
$login = $_POST['txt_login'] ?? "";
$senha = $_POST['txt_senha'] ?? "";
$nivel = $_POST['txt_nivel'] ?? "admin";


if (isset($_GET['acao']) && $_GET['acao'] == 'cadastrar') {
    if (!empty($login) && !empty($senha)) {
        $insert = $db->prepare("INSERT INTO usuarios (nome, login, senha, nivel) VALUES (?, ?, ?, ?)");
        
        $insert->bindValue(1, $nome);
        $insert->bindValue(2, $login);
        $insert->bindValue(3, $senha); 
        $insert->bindValue(4, $nivel);
        $insert->execute();

        header("location: usuarios.php");
    }
}


if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    $id = $_GET['id'];

    $del = $db->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
    $del->bindValue(1, $id);
    $del->execute();

    header("location: usuarios.php");
}


if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {
    $id = $_GET['id'];

    
    if(empty($senha)){
        $edit = $db->prepare("UPDATE usuarios SET nome = ?, login = ?, nivel = ? WHERE id_usuario = ?");
        $edit->bindValue(1, $nome);
        $edit->bindValue(2, $login);
        $edit->bindValue(3, $nivel);
        $edit->bindValue(4, $id);
    } else {
        
        $edit = $db->prepare("UPDATE usuarios SET nome = ?, login = ?, senha = ?, nivel = ? WHERE id_usuario = ?");
        $edit->bindValue(1, $nome);
        $edit->bindValue(2, $login);
        $edit->bindValue(3, $senha);
        $edit->bindValue(4, $nivel);
        $edit->bindValue(5, $id);
    }
    
    $edit->execute();
    header("Location: usuarios.php");
}
?>