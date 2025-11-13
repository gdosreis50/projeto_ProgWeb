<?php
// 1) CARREGUE A CLASSE DO USUÁRIO ANTES DA SESSÃO
include_once "./usuario.php";

// 2) INICIE A SESSÃO
session_start();

// 3) CONEXÃO COM O BANCO (após session_start é ok)
include_once "./config/conexaoAdmin.php";

// 4) Verifica se o usuário está logado
if (!isset($_SESSION['user'])) {
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header("Location: login.php");
    exit;
}

// 5) Só aceitar POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: perfilPessoal.php");
    exit;
}

// 6) Recebe e valida os valores (trim)
$nome_raw   = trim($_POST['nome'] ?? '');
$arroba_raw = trim($_POST['arroba'] ?? '');
$bio_raw    = trim($_POST['bio'] ?? '');

if ($nome_raw === '' || $arroba_raw === '') {
    $_SESSION['msg'] = "Nome e arroba são obrigatórios!";
    header("Location: perfilPessoal.php");
    exit;
}

// 7) Escapa para evitar quebra da query (mysqli_real_escape_string)
$nome   = mysqli_real_escape_string($conexao, $nome_raw);
$arroba = mysqli_real_escape_string($conexao, $arroba_raw);
$bio    = mysqli_real_escape_string($conexao, $bio_raw);

// 8) ID do usuário — force cast para inteiro
$idusuario = (int) $_SESSION['user']->idusuario;

// 9) Monta a query de update
$sql = "UPDATE usuario SET 
            nome = '$nome', 
            arroba = '$arroba', 
            bio = '$bio' 
        WHERE idusuario = $idusuario";

// 10) Executa e trata resultado
if (mysqli_query($conexao, $sql)) {
    // Atualiza os dados na sessão para refletir imediatamente
    $_SESSION['user']->nome   = $nome_raw;
    $_SESSION['user']->arroba = $arroba_raw;
    $_SESSION['user']->bio    = $bio_raw;

    $_SESSION['msg'] = "Perfil atualizado com sucesso!";
} else {
    // pega a mensagem de erro do MySQL para debug (remova em produção)
    $_SESSION['msg'] = "Erro ao atualizar perfil: " . mysqli_error($conexao);
}

mysqli_close($conexao);
header("Location: perfilPessoal.php");
exit;
?>