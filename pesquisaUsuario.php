<?php

    session_start();

    if (!isset($_SESSION['user'])){
    
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header ("Location: login.php");
    exit;
    }

    include_once "./config/conexaoAdmin.php";

    $q = $_GET["q"];
    $q = strtolower(trim($q)); //tira espaços vazios e deixa minusculo
    $q = mysqli_real_escape_string($conexao, $q); //tira caracteres especiais


    if ($q === ""){ 

        echo "";
        exit;
    }

    $q = strtolower($q);

    $result = mysqli_query($conexao, "SELECT arroba FROM usuario WHERE nome LIKE '%".$q."%' OR arroba LIKE '%".$q."%' LIMIT 10");        

    if(!$result){
        echo "Erro:" . mysqli_error($conexao);
        exit;
    }


    $links = [];
    while($row = mysqli_fetch_assoc($result)){
        $arroba = htmlspecialchars($row['arroba']);
        $links[] = "<a href='perfilTerceiro.php?arroba=$arroba' style='display:block; text-decoration:none; color:#0d6efd; margin:2px 0;'>@$arroba</a><br>";
    }

    if (count($links) > 0){
        echo implode("", $links);
    } else {
        echo "<span style='color:gray;'>Nenhum usuário encontrado</span>";
    }

?>