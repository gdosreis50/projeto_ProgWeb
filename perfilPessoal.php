<?php
include_once "./usuario.php";
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header("Location: login.php");
    exit;
}

include_once "./templates/head.php";
?>
<title>Perfil Pessoal</title>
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
                    <h1 class="name"><?= $_SESSION['user']->nome; ?></h1>
                    <div class="handle">@<?= $_SESSION['user']->arroba; ?></div>
                    <?php if (!empty($_SESSION['user']->bio)) : ?>
                        <p class="bio"><?= $_SESSION['user']->bio; ?></p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Botão de editar -->
            <div>
                <button class="btn btn-edit btn-azul" data-bs-toggle="modal" data-bs-target="#editarPerfilModal">✏️ Editar Perfil</button>
            </div>
        </article>
    </main>

    <!-- FEED PESSOAL -->
    <section class="feed-user">
        <h2>Suas Publicações, <?php echo $_SESSION['user']->nome; ?></h2>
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
                                        WHERE usuario.idusuario = " . $_SESSION['user']->idusuario . "
                                        ORDER BY post.idpost DESC LIMIT 10");

        while ($dados = mysqli_fetch_array($result, MYSQLI_ASSOC)) { ?>
            <article class="card card-post d-flex flex-row justify-content-between align-items-start"
                    id="cardFeed-<?php echo $dados['idpost'] ;?>" 
                                        data-user-arroba="<?php echo $dados['arroba'];?>"
                                        data-nome-user="<?php echo $dados['nome'];?>"
                                        data-conteudo-post="<?php echo $dados['legenda'];?>"
                                        data-id-post="<?php echo $dados['idpost'] ;?>" 
                                        data-id-user-post="<?php echo $dados['idusuario']; ?>" 
                                        data-iduser-coment="<?php echo $_SESSION['user']->idusuario; ?>"
                                        onclick="event.stopPropagation(); verComentarios(this)">
                <div class="info">
                    <div class="name"><?= $dados['nome']; ?></div>
                    <div class="handle">@<?= $dados['arroba']; ?></div>
                    <p class="bio"><?= $dados['legenda']; ?></p>

                    <div class="actions">
                        <?php
                        $likeCheck = $conexao->query("SELECT 1 FROM likepost WHERE idpost = " . $dados['idpost'] . " AND idusuario = " . $_SESSION['user']->idusuario . "");
                        $jaCurtiu = $likeCheck->num_rows > 0;

                        if ($jaCurtiu > 0){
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
                        }else {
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
                                        class="btn btn-comment" data-bs-toggle="modal" data-bs-target="#modalComent" onclick="event.stopPropagation(); postComent(this)"><i class="bi bi-chat-dots-fill"></i> Comentar</button>
                    </div>

                    <div class="meta">
                        <?php
                        $likes = mysqli_fetch_array($conexao->query("SELECT COUNT(idlike) FROM likepost WHERE idpost = " . $dados['idpost']));
                        $comentarios = mysqli_fetch_array($conexao->query("SELECT COUNT(idcomentario) FROM comentario WHERE idpost = " . $dados['idpost']));
                        ?>
                        <div id="numLike-<?php echo $dados['idpost']; ?>"><?= $likes[0]; ?></div>
                        <div> likes •</div>
                        <div id="numCom-<?php echo $dados['idpost'];?>"><?= $comentarios[0]; ?></div>
                        <div> comentários</div>

                    </div>
                </div>
                <!-- Botão de opções -->
                <div class="dropdown">
                        <button class="btn btn-azul btn-orange dropdown-toggle" type="button" id="dropdownOptions-<?= $dados['idpost']; ?>" data-bs-toggle="dropdown" aria-expanded="false" onclick="event.stopPropagation()">
                            <i class="bi bi-three-dots-vertical"></i>
                        </button>
                        
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownOptions-<?= $dados['idpost']; ?>">
                            <li>
                                <button class="dropdown-item btn-editar-post" type="button" onclick="event.stopPropagation() ;abrirModalEditar(this)"
                                    data-post="<?= $dados['idpost']; ?>"
                                    data-legenda="<?= htmlspecialchars($dados['legenda']); ?>"><i class="bi bi-pencil-fill"></i>&nbsp Editar</button>
                            </li>
                            <li>
                                <button data-user="<?php echo $_SESSION['user']->idusuario; ?>" data-post="<?php echo $dados['idpost']; ?>" class="dropdown-item btn-excluir-post" type="button" onclick="event.stopPropagation();modalExcluir(this)"><i class="bi bi-trash-fill"></i>&nbsp Excluir</button>
                            </li>
                        </ul>
                    </div>
            </article>
        <?php } ?>
        <div id="feed-container"></div>
        <div id="sentinela" data-feed="<?php echo $_SESSION['user']->idusuario; ?>"></div>
    </section>

    <!-- Modal de edição do perfil -->
    <div class="modal fade" id="editarPerfilModal" tabindex="-1" aria-labelledby="editarPerfilModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="editarPerfil.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editarPerfilModalLabel">✏️ Editar Perfil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" id="nome" name="nome" value="<?= $_SESSION['user']->nome; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="arroba" class="form-label">ID de usuário</label>
                            <input type="text" class="form-control" id="arroba" name="arroba" value="<?= $_SESSION['user']->arroba; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="bio" class="form-label">Bio (máx. 200 caracteres)</label>
                            <textarea class="form-control" id="bio" name="bio" rows="5" maxlength="200"><?= $_SESSION['user']->bio; ?></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-salvar">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de edição do post -->
    <div class="modal fade" id="editarPostModal" tabindex="-1" aria-labelledby="editarPostModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="editarPost.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editarPostModalLabel">✏️ Editar Post</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="idpostEdit" name="idpost">
                        <div class="mb-3">
                            <label for="legendaEdit" class="form-label">Legenda</label>
                            <textarea class="form-control" id="legendaEdit" name="legenda" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-salvar">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="toast-container position-fixed top-0 start-50 translate-middle-x">
        <div id="confirmaPostDeleteToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="3000" data-bs-autohide="true" style="pointer-events: none;">
            <div class="d-flex">
                <div class="toast-body" id="texto-Retorno">
                    História publicada com sucesso!
                </div>
            </div>
        </div>
    </div>

<!--------------------- Modal exclusão ------------------------------>

<div class="modal fade" id="modalExclu" tabindex="-1" aria-labelledby="editarPostModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="editarPost.php" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="excluirPostModalLabel">🗑️ Tem certeza que deseja excluir?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancelar" data-bs-dismiss="modal">Cancelar</button>
                        <button id="botConfirma" type="submit" class="btn btn-salvar">Sim, excluir!</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


<!-------------------------------Modal comentario--------------------------------------------------------->    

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
                    <textarea class="form-control" rows="5" id="criaComent" name="criaComent"  required></textarea>
                </div>
                <div class="actions comentar">
                    <input id="botComent" class="btn btn-info btn-azul" type="submit" value="Publicar">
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>