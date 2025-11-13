<?php
include_once "./usuario.php";
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header("Location: login.php");
    exit;
}

include_once "./config/conexaoAdmin.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: perfilPessoal.php");
    exit;
}

$idpost_raw = $_POST['idpost'] ?? '';
$legenda_raw = trim($_POST['legenda'] ?? '');

if ($idpost_raw === '' || $legenda_raw === '') {
    $_SESSION['msg'] = "Preencha todos os campos!";
    header("Location: perfilPessoal.php");
    exit;
}

$idpost = (int) $idpost_raw;
$legenda = mysqli_real_escape_string($conexao, $legenda_raw);
$idusuario = (int) $_SESSION['user']->idusuario;

// Atualiza apenas se o post for do usuário logado
$sql = "UPDATE post 
        SET legenda = '$legenda'
        WHERE idpost = $idpost AND idusuario = $idusuario";

if (mysqli_query($conexao, $sql)) {
    $_SESSION['msg'] = "Post atualizado com sucesso!";
} else {
    $_SESSION['msg'] = "Erro ao atualizar post: " . mysqli_error($conexao);
}

mysqli_close($conexao);
header("Location: perfilPessoal.php");
exit;
?>