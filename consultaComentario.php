<?php

include_once "./usuario.php";

session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user'])){
    
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header ("Location: login.php");
    exit;
}

if(isset($_GET['iduser']) && isset($_GET['idpost'])){

    if($_GET['iduser'] == $_SESSION['user']->idusuario){

        include_once "./config/conexaoAdmin.php";

        $sql = "SELECT comentario.idcomentario, comentario.comentario, usuario.nome, usuario.arroba, comentario.idusuario,
                COUNT(likecom.idlikecom) AS qtd_likes,
                SUM(CASE WHEN likecom.idusuario = ".$_GET['iduser']." THEN 1 ELSE 0 END) AS ja_curtiu 
                FROM comentario 
                JOIN usuario ON comentario.idusuario = usuario.idusuario 
                LEFT JOIN likecom ON likecom.idcomentario = comentario.idcomentario
                WHERE idpost = ".$_GET['idpost']."
                GROUP BY comentario.idcomentario, comentario.comentario, usuario.nome, usuario.arroba";

        $result = $conexao->query($sql);

        if($result && $result->num_rows > 0){
            $comentario = [];

            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                $comentario[] = $row;
            }
            echo json_encode($comentario);
        }else {
            echo json_encode([
                "status" => "erro",
                "mensagem" => "erro:". $sql."<br>". $conexao->error
            ]);
            
        }
    }

}
?>