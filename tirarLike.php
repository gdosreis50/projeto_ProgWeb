<?php


    session_start();

    if (!isset($_SESSION['user'])){
    
        $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
        header ("Location: login.php");
        exit;
    }

    if (isset($_GET['user']) && isset($_GET['post'])){ //não está entrando aqui

        include_once "./config/conexaoAdmin.php";

        $verificaLike = $conexao->query("SELECT COUNT(idlike) FROM likepost WHERE idpost = ".$_GET['post']." AND idusuario = ".$_GET['user']."");

        if($verificaLike->num_rows == 1){

            $sql = "DELETE FROM likepost WHERE idpost = ".$_GET['post']." AND idusuario = ".$_GET['user']."";


        }
        
        if($conexao->query($sql) === TRUE){

            $likes = mysqli_fetch_array($conexao->query("SELECT count(idlike) FROM likepost WHERE idpost = ".$_GET['post'].""));

            echo $likes[0];
        }
        else{
            echo "erro: ".$sql."<br>".$conexao->error;
        }

        }else{
            $likes = mysqli_fetch_array($conexao->query("SELECT count(idlike) FROM likepost WHERE idpost = ".$_GET['post'].""));

            echo $likes[0];
        }

?>