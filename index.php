<?php

// Design feito por Daniel Duarte. Backend por Gustavo Reis
// Não é um projeto gerado por IA. Porém, IAs foram utilizadas em partes para auxílio no desenvolvimento!




include_once "./config/conexaoAdmin.php";
include_once "./usuario.php";

session_start();

//--------------------------------- coletar informações do HTML para auth ------------------------------//
if (isset($_POST['arroba'])) {
    $arroba = $_POST['arroba'];
    $senha = $_POST['senha'];


    //------------------Consultar no BD os dados desse usuario selecionado---------------------------------//

    $consulta = mysqli_query($conexao, "select idusuario, arroba, nome, senha, bio, perfilusuario from usuario where arroba = '" . $arroba . "' ");
    $dados = mysqli_fetch_assoc($consulta);
    $user = null;

    //-------------------- Comparar BD com HTML -------------------------------------------------------//

    if ($dados != null) {
        $user = new Usuario($dados['idusuario'], $dados['arroba'], $dados['nome'], $dados['senha'], $dados['bio'], $dados['perfilusuario']);
    }

    if ($user != null && $user->validaUsuario($arroba, $senha)) {
        $_SESSION['user'] = $user;
    } else {
        $_SESSION['msg'] = "Insira usuário e senha!";
        header("Location: login.php");
        exit;
    }
} else if (!isset($_SESSION['user'])) {

    //$_SESSION['msg'] = "Faça login para acessar esta página!";
    header("Location: login.php");
    exit;
}


include_once './templates/head.php';
?>

<title>Feed Principal</title>
</head>

<body class="bg-main-feed">
    <?php
    include_once "./templates/menu-sup.php";
    ?>

    <!--------------------------------------  Área posts e etc ------------------------------------------>
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">

            <!-- =================== COLUNA ESQUERDA - PERFIL DO USUÁRIO =================== -->
            <div class="col-user col-12 col-md-3 mb-4">
                <div class="card ">
                    <div class="info">
                        <h5 class="card-title">
                            <a href="perfilPessoal.php" class="text-decoration-none">
                                @<?php echo $_SESSION['user']->arroba; ?>
                            </a>
                        </h5>
                        <p class="fw-bold mb-1"><?php echo $_SESSION['user']->nome; ?></p>
                        <p class="bio text-muted"><?php echo $_SESSION['user']->bio; ?></p>
                    </div>
                </div>
            </div>

            <!-- =================== COLUNA CENTRAL - FEED DE POSTS =================== -->
            <div class="col-12 col-md-6 mb-4 feed-scroll">
                <?php
                $result = mysqli_query($conexao, "SELECT      
                                                post.idpost, 
                                                post.legenda,
                                                post.idusuario, 
                                                usuario.nome, 
                                                usuario.arroba
                                            FROM post
                                            INNER JOIN usuario
                                                ON post.idusuario = usuario.idusuario
                                            WHERE 
                                                usuario.idusuario <> " . $_SESSION['user']->idusuario . "
                                            ORDER BY post.idpost DESC limit 10");

                while ($dados = mysqli_fetch_array($result, MYSQLI_ASSOC)) { ?>
                    <div class="card mb-4 border-0" id="cardFeed-<?php echo $dados['idpost']; ?>"
                        data-user-arroba="<?php echo $dados['arroba']; ?>"
                        data-nome-user="<?php echo $dados['nome']; ?>"
                        data-conteudo-post="<?php echo $dados['legenda']; ?>"
                        data-id-post="<?php echo $dados['idpost']; ?>"
                        data-id-user-post="<?php echo $dados['idusuario']; ?>"
                        data-iduser-coment="<?php echo $_SESSION['user']->idusuario; ?>"
                        onclick="event.stopPropagation(); verComentarios(this)">
                        <div class="card-body">
                            <div class="info">
                                <h6 class="name"><?php echo $dados['nome']; ?></h6>
                                <a href="perfilTerceiro.php?arroba=<?php echo $dados['arroba']; ?>" class="handle" onclick="event.stopPropagation()">@<?php echo $dados['arroba']; ?></a>
                                <p class="bio"><?php echo $dados['legenda']; ?></p>
                            </div>
                            <?php
                            $likeCheck = $conexao->query("SELECT 1 FROM likepost WHERE idpost = " . $dados['idpost'] . " AND idusuario = " . $_SESSION['user']->idusuario . "");
                            $jaCurtiu = $likeCheck->num_rows > 0;

                            ?>
                            <!-- Botões de interação -->
                            <div class="actions">
                                <?php
                                if ($jaCurtiu > 0) {
                                ?>
                                    <button type="button" class="btn btn-liked botao-like" id="botaoLike-<?php echo $dados['idpost']; ?>"
                                        data-liked="<?php echo $jaCurtiu ? 'true' : 'false'; ?>"
                                        data-user="<?php echo $_SESSION['user']->idusuario; ?>"
                                        data-post="<?php echo $dados['idpost']; ?>"

                                        onclick="event.stopPropagation(); toggleLike(this)">
                                        <i id="iPost-<?php echo $dados['idpost']; ?>" class="bi bi-heart-fill"></i> Like
                                    </button>

                                <?php
                                } else {
                                ?>
                                    <button type="button" class="btn btn-like botao-like"
                                        data-liked="<?php echo $jaCurtiu ? 'true' : 'false'; ?>"
                                        data-user="<?php echo $_SESSION['user']->idusuario; ?>"
                                        data-post="<?php echo $dados['idpost']; ?>"

                                        onclick="event.stopPropagation(); toggleLike(this)">
                                        <i class="bi bi-heart-fill" id="iPost-<?php echo $dados['idpost']; ?>"></i> Like
                                    </button>

                                <?php
                                }

                                ?>
                                <button data-user-arroba="<?php echo $dados['arroba']; ?>"
                                    data-nome-user="<?php echo $dados['nome']; ?>"
                                    data-conteudo-post="<?php echo $dados['legenda']; ?>"
                                    data-id-post="<?php echo $dados['idpost']; ?>"
                                    data-id-user-post="<?php echo $dados['idusuario']; ?>"
                                    data-iduser-coment="<?php echo $_SESSION['user']->idusuario; ?>"
                                    class="btn btn-comment" data-bs-toggle="modal" data-bs-target="#modalComent"

                                    onclick="event.stopPropagation(); postComent(this)"><i class="bi bi-chat-dots-fill"></i> Comentar</button>

                            </div>
                            <div class="meta">
                                <?php
                                $likes = mysqli_fetch_array($conexao->query("SELECT COUNT(idlike) FROM likepost WHERE idpost = " . $dados['idpost']));
                                $comentarios = mysqli_fetch_array($conexao->query("SELECT COUNT(idcomentario) FROM comentario WHERE idpost = " . $dados['idpost']));
                                ?>
                                <div id="numLike-<?php echo $dados['idpost']; ?>"><?= $likes[0]; ?></div>
                                <div> likes • </div>
                                <div id="numCom-<?php echo $dados['idpost']; ?>"><?= $comentarios[0]; ?></div>
                                <div>comentários</div>
                            </div>
                        </div>
                    </div>
                <?php } ?>

                <div id="feed-container"></div>
                <div id="sentinela" data-feed="feed"></div>

            </div>


            <!-- =================== COLUNA DIREITA - PESQUISA E NOVA HISTÓRIA =================== -->
            <div class="col-12 col-md-3 mb-4">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="d-grid mt-3">
                            <button type="button" class="btn btn-outline-dark btn-nova-hist" data-bs-toggle="modal" data-bs-target="#modalPubli">
                                <i class="bi bi-plus-circle"></i> &nbsp Nova História
                            </button>
                        </div>
                        <div class="form-floating mb-3">
                            <input type="search" name="pesquisa" id="pesquisa" class="form-control" placeholder="Procure Viajantes" onkeyup="showHint(this.value)">
                            <label for="pesquisa"><i class="bi bi-search"></i>&nbsp &nbspProcure Viajantes</label>
                        </div>
                        <div id="resultadoPesquisa"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <!---------------------- Fading modal criar post --------------------------------------------------------->
    <div class="modal fade" id="modalPubli" tabindex="1">

        <div class="modal-dialog">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">🗺️ Conte uma nova história...</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">
                    <textarea class="form-control mb-3" rows="5" id="criaPost" name="criaPost"></textarea>
                    <div class="input-group-btn modal-footer">
                        <input class="btn btn-salvar" type="submit" value="Publicar" onclick="criarPost()">
                    </div>
                </div>
            </div>
        </div>


    </div>

    <!----------------------------------------------------------------- Fading modal comentar post ---------------------------------------------------------->
    <div class="modal fade" id="modalComent" tabindex="1">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title"><i class="bi bi-chat-heart"></i> Seja respeitoso!</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">

                    <div class="card mb-4 border-0">
                        <div class="card-body">
                            <div class="info">


                                <h6 id="nomeModalComent" class="name"></h6>
                                <label id="arrobaModalComent" class="handle"></label>
                                <p id="legendaModalComent" class="bio"></p>


                            </div>
                        </div>
                    </div>
                    <label for="criaComent">Escreva seu comentário...</label>
                    <textarea class="form-control" rows="5" id="criaComent" name="criaComent" required></textarea>
                </div>
                <div class="actions comentar">
                    <input id="botComent" class="btn btn-info btn-azul" type="submit" value="Publicar">
                </div>



            </div>
        </div>
    </div>

    <!---------------- Fading Modal ver post ----------------------------------------------------------------------------------->
    <div class="modal fade" id="modalPost" tabindex="1">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Modal body -->
                <div class="modal-body">

                    <div class="card mb-4 border-0">
                        <div class="card-body">
                            <div class="info">


                                <h6 id="nomeModalComentPost" class="name"></h6>
                                <label id="arrobaModalComentPost" class="handle"></label>
                                <p id="legendaModalComentPost" class="bio"></p>
                            </div>

                            <div class="meta">
                                <div id="numLikePost"></div>
                                <div> likes • </div>
                                <div id="numComPost"></div>
                                <div>comentários</div>
                            </div>
                        </div>
                    </div>
                    <div id="listaComent" class="mt-3">
                        <div class="info">
                            <h6 id="nomeModalComentario" class="name"></h6>
                            <label id="arrobaModalComentario" class="handle"></label>
                            <p id="legendaModalComentario" class="bio"></p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>


    <!---------------------------- Toast --------------------------------------------------------------------------------------------->

    <div class="toast-container position-fixed top-0 start-50 translate-middle-x">
        <div id="confirmaPostToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000" data-bs-autohide="true" style="pointer-events: none;">
            <div class="d-flex">
                <div class="toast-body" id="texto-Retorno">
                    História publicada com sucesso!
                </div>
            </div>
        </div>
    </div>

    


    <script src="script.js"></script>
</body>

</html>