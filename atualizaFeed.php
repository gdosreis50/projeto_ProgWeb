<?php


include_once "./config/conexaoAdmin.php";
include_once "./usuario.php";
session_start();

if (!isset($_SESSION['user'])){
    
    $_SESSION['msg'] = "Entre em sua conta para acessar este recurso!";
    header ("Location: login.php");
    exit;
}

if (isset($_GET['arroba'])){

    if($_GET['arroba'] === "feed"){


    $user = $_SESSION['user']->idusuario;

    $pagina = isset($_GET['pagina'])? (int)$_GET['pagina']: 1;
    $limite = 10;
    $offset = ($pagina - 1) * $limite;

    $sql = "SELECT      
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
                ORDER BY post.idpost DESC limit ".$limite." OFFSET ".$offset."";

    $result = $conexao->query($sql);

    if ($result->num_rows === 0){
        echo "FIM";
        exit;
    }


        while($post = $result->fetch_assoc()){

            $likeCheck = $conexao->query("SELECT 1 FROM likepost WHERE idpost = " . $post['idpost'] . " AND idusuario = " . $user . "");
            $jaCurtiu = $likeCheck->num_rows > 0;

            $likes = mysqli_fetch_array($conexao->query("SELECT COUNT(idlike) FROM likepost WHERE idpost = " . $post['idpost']));
            $comentarios = mysqli_fetch_array($conexao->query("SELECT COUNT(idcomentario) FROM comentario WHERE idpost = " . $post['idpost']));

            if ($jaCurtiu > 0){
                $jaCurtiu = $jaCurtiu ? 'true' : 'false';
                echo "
                    <div class='card mb-4 border-0' id='cardFeed-{$post['idpost']}'
                                data-user-arroba='{$post['arroba']}'
                                data-nome-user='{$post['nome']}'
                                data-conteudo-post='{$post['legenda']}'
                                data-id-post='{$post['idpost']}'
                                data-id-user-post='{$post['idusuario']}'
                                data-iduser-coment='{$user}'
                                onclick='event.stopPropagation(); verComentarios(this)'>
                                <div class='card-body'>
                                    <div class='info'>
                                        <h6 class='name'>{$post['nome']}</h6>
                                        <a href='perfilTerceiro.php?arroba={$post['arroba']}' class='handle' onclick='event.stopPropagation()'>@{$post['arroba']}</a>
                                        <p class='bio'>{$post['legenda']}</p>
                                    </div>

                                    <!-- Botões de interação -->
                                    <div class='actions'>
                                            <button type='button' class='btn btn-liked botao-like' id='botaoLike-{$post['idpost']}'
                                                data-liked='{$jaCurtiu}'
                                                data-user='{$user}'
                                                data-post='{$post['idpost']}'

                                                onclick='event.stopPropagation(); toggleLike(this)'>
                                                <i id='iPost-{$post['idpost']}' class='bi bi-heart-fill'></i> Like
                                            </button>
                                            <button data-user-arroba='{$post['arroba']}'
                                            data-nome-user='{$post['nome']}'
                                            data-conteudo-post='{$post['legenda']}'
                                            data-id-post='<{$post['idpost']}'
                                            data-id-user-post='{$post['idusuario']}'
                                            data-iduser-coment='{$user}'
                                            class='btn btn-comment' data-bs-toggle='modal' data-bs-target='#modalComent'

                                            onclick='event.stopPropagation(); postComent(this)'><i class='bi bi-chat-dots-fill'></i> Comentar</button>

                                    </div>
                                    <div class='meta'>

                                        <div id='numLike-{$post['idpost']}'> {$likes[0]}</div>
                                        <div> likes • </div>
                                        <div id='numCom-{$post['idpost']}'> {$comentarios[0]}</div>
                                        <div>comentários</div>
                                    </div>
                                </div>
                            </div>
                
                ";

            }else{

                $jaCurtiu = $jaCurtiu ? 'true' : 'false';
                echo "
                    <div class='card mb-4 border-0' id='cardFeed-{$post['idpost']}'
                                data-user-arroba='{$post['arroba']}'
                                data-nome-user='{$post['nome']}'
                                data-conteudo-post='{$post['legenda']}'
                                data-id-post='{$post['idpost']}'
                                data-id-user-post='{$post['idusuario']}'
                                data-iduser-coment='{$user}'
                                onclick='event.stopPropagation(); verComentarios(this)'>
                                <div class='card-body'>
                                    <div class='info'>
                                        <h6 class='name'>{$post['nome']}</h6>
                                        <a href='perfilTerceiro.php?arroba={$post['arroba']}' class='handle' onclick='event.stopPropagation()'>@{$post['arroba']}</a>
                                        <p class='bio'>{$post['legenda']}</p>
                                    </div>

                                    <!-- Botões de interação -->
                                    <div class='actions'>
                                            <button type='button' class='btn btn-like botao-like'
                                                data-liked='{$jaCurtiu}'
                                                data-user='{$user}'
                                                data-post='{$post['idpost']}'

                                                onclick='event.stopPropagation(); toggleLike(this)'>
                                                <i class='bi bi-heart-fill' id='iPost-{$post['idpost']}'></i> Like
                                            </button>

                                            <button data-user-arroba='{$post['arroba']}'
                                            data-nome-user='{$post['nome']}'
                                            data-conteudo-post='{$post['legenda']}'
                                            data-id-post='<{$post['idpost']}'
                                            data-id-user-post='{$post['idusuario']}'
                                            data-iduser-coment='{$user}'
                                            class='btn btn-comment' data-bs-toggle='modal' data-bs-target='#modalComent'

                                            onclick='event.stopPropagation(); postComent(this)'><i class='bi bi-chat-dots-fill'></i> Comentar</button>

                                    </div>
                                    <div class='meta'>

                                        <div id='numLike-{$post['idpost']}'> {$likes[0]}</div>
                                        <div> likes • </div>
                                        <div id='numCom-{$post['idpost']}'> {$comentarios[0]}</div>
                                        <div>comentários</div>
                                    </div>
                                </div>
                            </div>
                
                ";

            }
        }
    }

    
    else{

    $user = $_SESSION['user']->idusuario;

    $idUser = intval($_GET['arroba']);

    $pagina = isset($_GET['pagina'])? (int)$_GET['pagina']: 1;
    $limite = 10;
    $offset = ($pagina - 1) * $limite;

    $sql = "SELECT      
                post.idpost, 
                post.legenda,
                post.idusuario, 
                usuario.nome, 
                usuario.arroba
                FROM post
                INNER JOIN usuario
                ON post.idusuario = usuario.idusuario
                WHERE 
                usuario.idusuario = " . $idUser . "
                ORDER BY post.idpost DESC limit ".$limite." OFFSET ".$offset."";

    $result = $conexao->query($sql);

    if ($result->num_rows === 0){
        echo "FIM";
        exit;
    }


        while($post = $result->fetch_assoc()){

            $likeCheck = $conexao->query("SELECT 1 FROM likepost WHERE idpost = " . $post['idpost'] . " AND idusuario = " . $user . "");
            $jaCurtiu = $likeCheck->num_rows > 0;

            $likes = mysqli_fetch_array($conexao->query("SELECT COUNT(idlike) FROM likepost WHERE idpost = " . $post['idpost']));
            $comentarios = mysqli_fetch_array($conexao->query("SELECT COUNT(idcomentario) FROM comentario WHERE idpost = " . $post['idpost']));

            if ($jaCurtiu > 0){
                $jaCurtiu = $jaCurtiu ? 'true' : 'false';
                echo "
                    <div class='card mb-4 border-0' id='cardFeed-{$post['idpost']}'
                                data-user-arroba='{$post['arroba']}'
                                data-nome-user='{$post['nome']}'
                                data-conteudo-post='{$post['legenda']}'
                                data-id-post='{$post['idpost']}'
                                data-id-user-post='{$post['idusuario']}'
                                data-iduser-coment='{$user}'
                                onclick='event.stopPropagation(); verComentarios(this)'>
                                <div class='card-body'>
                                    <div class='info'>
                                        <h6 class='name'>{$post['nome']}</h6>
                                        <a href='perfilTerceiro.php?arroba={$post['arroba']}' class='handle' onclick='event.stopPropagation()'>@{$post['arroba']}</a>
                                        <p class='bio'>{$post['legenda']}</p>
                                    </div>

                                    <!-- Botões de interação -->
                                    <div class='actions'>
                                            <button type='button' class='btn btn-liked botao-like' id='botaoLike-{$post['idpost']}'
                                                data-liked='{$jaCurtiu}'
                                                data-user='{$user}'
                                                data-post='{$post['idpost']}'

                                                onclick='event.stopPropagation(); toggleLike(this)'>
                                                <i id='iPost-{$post['idpost']}' class='bi bi-heart-fill'></i> Like
                                            </button>
                                            <button data-user-arroba='{$post['arroba']}'
                                            data-nome-user='{$post['nome']}'
                                            data-conteudo-post='{$post['legenda']}'
                                            data-id-post='<{$post['idpost']}'
                                            data-id-user-post='{$post['idusuario']}'
                                            data-iduser-coment='{$user}'
                                            class='btn btn-comment' data-bs-toggle='modal' data-bs-target='#modalComent'

                                            onclick='event.stopPropagation(); postComent(this)'><i class='bi bi-chat-dots-fill'></i> Comentar</button>

                                    </div>
                                    <div class='meta'>

                                        <div id='numLike-{$post['idpost']}'> {$likes[0]}</div>
                                        <div> likes • </div>
                                        <div id='numCom-{$post['idpost']}'> {$comentarios[0]}</div>
                                        <div>comentários</div>
                                    </div>
                                </div>
                            </div>
                
                ";

            }else{

                $jaCurtiu = $jaCurtiu ? 'true' : 'false';
                echo "
                    <div class='card mb-4 border-0' id='cardFeed-{$post['idpost']}'
                                data-user-arroba='{$post['arroba']}'
                                data-nome-user='{$post['nome']}'
                                data-conteudo-post='{$post['legenda']}'
                                data-id-post='{$post['idpost']}'
                                data-id-user-post='{$post['idusuario']}'
                                data-iduser-coment='{$user}'
                                onclick='event.stopPropagation(); verComentarios(this)'>
                                <div class='card-body'>
                                    <div class='info'>
                                        <h6 class='name'>{$post['nome']}</h6>
                                        <a href='perfilTerceiro.php?arroba={$post['arroba']}' class='handle' onclick='event.stopPropagation()'>@{$post['arroba']}</a>
                                        <p class='bio'>{$post['legenda']}</p>
                                    </div>

                                    <!-- Botões de interação -->
                                    <div class='actions'>
                                            <button type='button' class='btn btn-like botao-like'
                                                data-liked='{$jaCurtiu}'
                                                data-user='{$user}'
                                                data-post='{$post['idpost']}'

                                                onclick='event.stopPropagation(); toggleLike(this)'>
                                                <i class='bi bi-heart-fill' id='iPost-{$post['idpost']}'></i> Like
                                            </button>

                                            <button data-user-arroba='{$post['arroba']}'
                                            data-nome-user='{$post['nome']}'
                                            data-conteudo-post='{$post['legenda']}'
                                            data-id-post='<{$post['idpost']}'
                                            data-id-user-post='{$post['idusuario']}'
                                            data-iduser-coment='{$user}'
                                            class='btn btn-comment' data-bs-toggle='modal' data-bs-target='#modalComent'

                                            onclick='event.stopPropagation(); postComent(this)'><i class='bi bi-chat-dots-fill'></i> Comentar</button>

                                    </div>
                                    <div class='meta'>

                                        <div id='numLike-{$post['idpost']}'> {$likes[0]}</div>
                                        <div> likes • </div>
                                        <div id='numCom-{$post['idpost']}'> {$comentarios[0]}</div>
                                        <div>comentários</div>
                                    </div>
                                </div>
                            </div>
                
                ";

            }
        }


    }
}

?>