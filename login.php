<?php 
    include_once "./templates/head.php";

    session_start();
?>

    <title>TripStory - Login</title>
</head>
<body  class="bg-colour">
<?php
include_once "./templates/menu-sup.php";
?>

    <div class="card-form">
        <div class="form">
            <h1 id="fontMenu" class="text-form">Entre com sua conta</h1>
            <form action="index.php" method="POST">
                <div class="form-floating mb-3 mt3">
                    
                    <input type="text" class="form-control" name="arroba" id="arroba" placeholder="Usuário" required>
                    <label for="usuario">Usuário</label>

                </div>
                <div class="form-floating mb-3 mt3">
                    <input type="password" class="form-control" name="senha" id="senha" placeholder="Senha" required>
                    <label for="senha">Senha</label>
                </div>
                <div class="btn-login">
                    <input class="btn btn-secondary" type="submit" value="Login">
                </div>
            </form>
            <div class="general-text">
            <?php
                if (isset ($_SESSION['msg'])){
                    echo $_SESSION['msg'];
                    session_destroy();
                }  
            ?>
            </div>
            <div class="link-form">
                <a href="cadastro.php">Não tem conta? Cadastre-se</a>
            </div>
        </div>
    </div>
</body>
</html>