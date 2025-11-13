<?php

include_once "./usuario.php";
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])){
    
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header ("Location: login.php");
    exit;
}


if (isset($_GET['comentario']) && isset($_GET['idusercoment']) && isset($_GET['idpost']) && isset($_GET['iduserpost'])){

    if($_SESSION['user']->idusuario == $_GET['idusercoment']){

        include_once "./config/conexaoAdmin.php";

        $sql = "INSERT INTO comentario (comentario, idusuario, idpost) VALUES ('".$_GET['comentario']."', ".$_GET['idusercoment'].", ".$_GET['idpost'].")";

        if($conexao->query($sql) === true){
            $coments = mysqli_fetch_array($conexao->query("SELECT COUNT(idcomentario) FROM comentario WHERE idpost = ".$_GET['idpost'].""));
            
            echo json_encode([
                "status" => "sucesso",
                "mensagem" => "Comentário Criado com sucesso!",
                "total_coment" => $coments[0]
            ]);

        }else{
            echo json_encode([
                "status" => "erro",
                "mensagem" => "erro:". $sql."<br>". $conexao->error
            ]);
        }

    }
}

$conexao->close()

?>