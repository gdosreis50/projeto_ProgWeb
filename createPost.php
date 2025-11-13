<?php

include_once "./usuario.php";
session_start();


if (!isset($_SESSION['user'])){
    
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header ("Location: login.php");
    exit;
}

if (isset($_GET['texto'])){
    include_once "./config/conexaoAdmin.php";


    $sql = "INSERT INTO post (legenda, idusuario) VALUES ('".$_GET['texto']."', ".$_SESSION['user']->idusuario.")";

    if ($conexao->query($sql) === TRUE){
        echo "Publicação Criada com Sucesso!";
    } else {
        echo "Error: ".$sql. "<br>".$conexao->error;
    }
    
}

?>