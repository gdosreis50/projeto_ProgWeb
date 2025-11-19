<?php
include_once "./usuario.php";
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header("Location: login.php");
    exit;
}

if (isset($_GET['arroba'])){

    if($_GET['arroba'] == $_SESSION['user']->arroba){
        header("Location: perfilPessoal.php");
        exit;
    }

    include_once "./config/conexaoAdmin.php";
    $outroUsuario = $_GET['arroba'];

    
    $result = mysqli_query($conexao, "SELECT idusuario, arroba, nome, bio FROM usuario WHERE arroba = '".$outroUsuario."'");
    $dados = mysqli_fetch_assoc($result);

    $nomeUsuario = $dados['nome'];
    $arrobaUsuario = $dados['arroba'];
    $bioUsuario = $dados['bio'];
    $idusuarioVisitado = $dados['idusuario'];

}else {
    header("Location: index.php");
    exit;
}

include_once "./templates/head.php";
?>

<title><?php echo $nomeUsuario; ?></title>
</head>

<body class="bg-perfil">
    <?php
    include_once "./templates/menu-sup.php";
    ?>
    <!-- PERFIL -->
    <main class="container">
        <article class="card d-flex flex-row justify-content-between align-items-start p-3">
            <div class="d-flex align-items-start">
                <div class="avatar me-3" style="font-size: 2rem;">👤</div>
                <div class="info">
                    <h1 class="name"><?= $nomeUsuario; ?></h1>
                    <div class="handle">@<?= $arrobaUsuario; ?></div>
                    <?php if (!empty($bioUsuario)) : ?>
                        <p class="bio"><?= $bioUsuario; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Botão de editar -->
           
        </article>
    </main>

    <!-- FEED PESSOAL -->
    <section class="feed-user">
        <h2>Publicações de <?php echo $nomeUsuario; ?></h2>

        <?php
        include_once "./config/conexaoAdmin.php";
        $result = mysqli_query($conexao, "SELECT
                                            post.idpost,
                                            post.legenda,
                                            post.idusuario,
                                            usuario.nome,
                                            usuario.arroba
                                        FROM post
                                        INNER JOIN usuario ON post.idusuario = usuario.idusuario
                                        WHERE usuario.idusuario = " . $idusuarioVisitado . "
                                        ORDER BY post.idpost DESC LIMIT 10");

        while ($dados = mysqli_fetch_array($result, MYSQLI_ASSOC)) { ?>
            <article class="card" id="cardFeed-<?php echo $dados['idpost'] ;?>" 
                                        data-user-arroba="<?php echo $dados['arroba'];?>"
                                        data-nome-user="<?php echo $dados['nome'];?>"
                                        data-conteudo-post="<?php echo $dados['legenda'];?>"
                                        data-id-post="<?php echo $dados['idpost'] ;?>" 
                                        data-id-user-post="<?php echo $dados['idusuario']; ?>" 
                                        data-iduser-coment="<?php echo $_SESSION['user']->idusuario; ?>"
                                        onclick="event.stopPropagation(); verComentarios(this)">
                <div class="info">
                    <div><a class="handle" href="perfilTerceiro.php?arroba=<?php echo $dados['arroba'];?>">@<?= $dados['arroba']; ?></a></div>
                    <div class="name"><?= $dados['nome']; ?></div>
                    <p class="bio"><?= $dados['legenda']; ?></p>

                    <div class="actions">
                        <?php
                        $likeCheck = $conexao->query("SELECT 1 FROM likepost WHERE idpost = " . $dados['idpost'] . " AND idusuario = " . $_SESSION['user']->idusuario . "");
                        $jaCurtiu = $likeCheck->num_rows > 0;

                        if($jaCurtiu > 0){
                            ?>
                            <button type="button" 
                            class="btn btn-liked botao-like" 
                            data-liked="<?php echo $jaCurtiu ? 'true' : 'false'; ?>" 
                            data-user="<?php echo $_SESSION['user']->idusuario; ?>" 
                            data-post="<?php echo $dados['idpost']; ?>" 
                            onclick="event.stopPropagation();toggleLike(this)">
                            <i class="bi bi-heart-fill" id="iPost-<?php echo $dados['idpost'];?>"></i> Like
                        </button>
                            <?php
                        }else{
                            ?>
                            <button type="button" 
                            class="btn btn-like botao-like" 
                            data-liked="<?php echo $jaCurtiu ? 'true' : 'false'; ?>" 
                            data-user="<?php echo $_SESSION['user']->idusuario; ?>" 
                            data-post="<?php echo $dados['idpost']; ?>" 
                            onclick="event.stopPropagation();toggleLike(this)">
                            <i class="bi bi-heart-fill" id="iPost-<?php echo $dados['idpost'];?>"></i> Like
                        </button>
                            <?php
                        }

                        ?>
                        
                        <button data-user-arroba="<?php echo $dados['arroba'];?>"
                                data-nome-user="<?php echo $dados['nome'];?>"
                                data-conteudo-post="<?php echo $dados['legenda'];?>"
                                data-id-post="<?php echo $dados['idpost'] ;?>" 
                                data-id-user-post="<?php echo $dados['idusuario']; ?>" 
                                data-iduser-coment="<?php echo $_SESSION['user']->idusuario; ?>" 
                                class="btn btn-comment" data-bs-toggle="modal" data-bs-target="#modalComent" onclick="event.stopPropagation();postComent(this)"><i class="bi bi-chat-dots-fill"></i> Comentar</button>
                    </div>

                    <div class="meta">
                                <?php
                                $likes = mysqli_fetch_array($conexao->query("SELECT COUNT(idlike) FROM likepost WHERE idpost = " . $dados['idpost']));
                                $comentarios = mysqli_fetch_array($conexao->query("SELECT COUNT(idcomentario) FROM comentario WHERE idpost = " . $dados['idpost']));
                                ?>
                                <div id="numLike-<?php echo $dados['idpost']; ?>">
                                    <?= $likes[0]; ?> 
                                </div>
                                <div> likes </div>
                                 • 
                                <div id="numCom-<?php echo $dados['idpost'];?>">
                                    <?= $comentarios[0]; ?> 
                                </div> 
                                <div> comentários</div>
                                
                    
                </div>
            </article>
        <?php } ?>
        <div id="feed-container"></div>
        <div id="sentinela" data-feed="<?php echo $idusuarioVisitado; ?>"></div>
    </section>

<!--------------------------------------Modal comentário--------------------------------------------------------------------------------------->

    <div class="modal fade" id="modalComent" tabindex="2">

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
                    <textarea class="form-control" rows="5" id="criaComent" name="criaComent"  required></textarea>
                </div>
                <div class="actions comentar">
                    <input id="botComent" class="btn btn-like" type="submit" value="Publicar">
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


    <script src="script.js"></script>
</body>

</html>