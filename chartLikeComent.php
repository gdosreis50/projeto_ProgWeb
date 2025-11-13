<?php
    include './config/conexaoAdmin.php';




    //$total = mysqli_fetch_array($conexao->query("select count(*) from categoria"));

    $sql = "select arroba, count(idlikecom) total from usuario, likecom where usuario.idusuario = likecom.idusuario group by usuario.idusuario";

    $result = $conexao->query($sql);

    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

    $conexao->close();

    header("Content-type: application/json");
    echo json_encode(['data'=>$rows]);
?>  