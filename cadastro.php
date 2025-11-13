<?php
include_once "./templates/head.php";
include_once "./config/conexaoAdmin.php";

session_start();

if (isset($_POST["arroba"]) && ($_POST["nome"]) && ($_POST["senha"]) && ($_POST["confSenha"])) {

    $total = mysqli_fetch_array($conexao->query("select count(*) from usuario where arroba = '" . $_POST['arroba'] . "'"));

    if ($total[0] != 0) { //vê a primeira posição do vetor retornado para o if
        $_SESSION['confirma'] = "Este nome de usuário já existe. Crie outro!";
    } else {
        if ($_POST['senha'] == $_POST['confSenha']) {
            $sql = "insert into usuario (arroba, nome, senha) values (
                    '" . $_POST['arroba'] . "',
                    '" . $_POST['nome'] . "',
                    '" . $_POST['senha'] . "')";

            if ($conexao->query($sql) === TRUE) {

                $_SESSION['confirma'] = "Usuario criado com sucesso!";
                header ("Location: login.php");
                exit;
            } else {
                echo "Error: " . $sql . "<br>" . $conexao->error;
            }
        } else {
            $_SESSION['confirma'] = "Digite sua senha corretamente duas vezes!";
        }
    }
}

?>

<title>TripStory - Cadastre-se!</title>
</head>

<body class="bg-colour">
    <?php
    include_once "./templates/menu-sup.php";
    ?>

    <div class="card-form">
        <div class="form">
            <h1 id="fontMenu" class="text-form">Cadastre-se</h1>
            <form action="cadastro.php" method="POST">
                <div class="form-floating mb-3 mt3">
                    <input type="text" class="form-control" name="nome" id="nome" placeholder="nome" required>
                    <label for="nome">Nome</label>
                </div>
                <div class="form-floating mb-3 mt3">
                    <input type="text" class="form-control" name="arroba" id="arroba" placeholder="arroba" required>
                    <label for="arroba">@NomeDeUsuario</label>
                </div>
                <div class="form-floating mb-3 mt3">
                    <input type="password" class="form-control" name="senha" id="senha" placeholder="Senha" required>
                    <label for="senha">Senha</label>
                </div>
                <div class="form-floating mb-3 mt3">
                    <input type="password" class="form-control" name="confSenha" id="confSenha" placeholder="confSenha" required>
                    <label for="confSenha">Confirme a Senha</label>
                </div>
                <div class="btn-login">
                    <input class="btn btn-secondary" type="submit" value="Cadastrar">
                </div>
            </form>
            <div class="general-text">
                <?php
                if (isset($_SESSION['confirma'])) {
                    echo $_SESSION['confirma'];

                    if ($_SESSION['confirma'] == "Usuario criado com sucesso!") {
                ?>
                        <br>
                <?php
                        $_SESSION['confirma'] = "";
                        session_destroy();
                    } else {
                        $_SESSION['confirma'] = "";
                        session_destroy();
                    }
                }
                ?>
            </div>
            <div class="link-form">
                <a href="login.php">Já possui uma conta?</a>
            </div>
        </div>

    </div>
</body>

</html>