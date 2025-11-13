<?php

    include_once "./usuario.php";
    session_start();

    if (!isset($_SESSION['user'])){
    
        $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
        header ("Location: login.php");
        exit;
    }

    if (isset($_GET['user']) && isset($_GET['coment'])){
        if($_GET['user'] == $_SESSION['user']->idusuario){

            include_once "./config/conexaoAdmin.php";

            $verificaLike = $conexao->query("SELECT COUNT(idlikecom) FROM likecom WHERE idcomentario = ".$_GET['coment']." AND idusuario = ".$_GET['user']."");
            $dado = mysqli_fetch_array($verificaLike);


            if($dado[0] == 0){

            $sql = "INSERT INTO likecom (idcomentario, idusuario) VALUES (".$_GET['coment'].", ".$_GET['user'].")";

                if($conexao->query($sql) === TRUE){

                    $likes = mysqli_fetch_array($conexao->query("SELECT count(idlikecom) FROM likecom WHERE idcomentario = ".$_GET['coment'].""));

                    echo $likes[0];
                }
            else{
                echo "erro: ".$sql."<br>".$conexao->error;
            }
            }
        }else{
            $likes = mysqli_fetch_array($conexao->query("SELECT count(idlikecom) FROM likecom WHERE idcomentario = ".$_GET['coment'].""));

            echo $likes[0];
        }
    }

?>