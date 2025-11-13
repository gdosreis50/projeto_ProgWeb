<?php

include_once "./usuario.php";
include_once "./config/conexaoAdmin.php";
session_start();


if (!isset($_SESSION['user'])){
    
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header ("Location: login.php");
    exit;
}

if(isset($_GET['user']) && isset($_GET['post'])){

    if($_GET['user'] == $_SESSION['user']->idusuario){

        $sqlLike = "DELETE FROM likepost WHERE idpost = ".$_GET['post']."";

        if ($conexao->query($sqlLike) === TRUE){

            $sqlLikeCom = "DELETE likecom FROM likecom JOIN comentario ON likecom.idcomentario = comentario.idcomentario 
            WHERE comentario.idpost = ".$_GET['post']."";

            if ($conexao->query($sqlLikeCom) === TRUE){

                $sqlCom = "DELETE FROM comentario WHERE idpost = ".$_GET['post']."";

                if($conexao->query($sqlCom)){
                    $sql = "DELETE FROM post WHERE idpost = ".$_GET['post']."";

                    if ($conexao->query($sql) === TRUE){
                        echo "Publicação Excluída!";
                    } else {
                        echo "Error: ".$sql. "<br>".$conexao->error;
                    }
                }else {
                    echo "Error: ".$sqlCom. "<br>".$conexao->error;
                }
        }else {
            echo "Error: ".$sqlLikeCom. "<br>".$conexao->error;
        }
    } else {
        echo "Error: ".$sqlLike. "<br>".$conexao->error;
    }
}
}