<?php
$paginaAtual = basename($_SERVER['PHP_SELF']);
?>

<header class="menu-sup">
  <nav class="navbar navbar-expand-lg navbar-dark menu-sup">
    <div class="container-fluid">
      <!-- Logo à esquerda -->
      <div class="menu-logo">
        <a class="navbar-brand" href="index.php">
          <img src="./img/logo.svg" alt="Logo" width="40" height="40" class="d-inline-block align-text-top">
          <p>TripStory</p>
        </a>
      </div>

      <!-- Botão para colapsar menu em telas pequenas -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu à direita -->
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav me-2">

          <?php if ($paginaAtual != 'cadastro.php' && $paginaAtual != 'login.php'): ?>
            <li class="nav-item">
              <a class="nav-link active" href="index.php">
                <i class="bi bi-layout-text-sidebar-reverse"></i> Feed de Histórias
              </a>
            </li>


            <li class="nav-item">
              <a class="nav-link active" href="perfilPessoal.php">
                <i class="bi bi-person-circle"></i> Meu Perfil
              </a>
            </li>

            <?php
            if ($_SESSION['user']->perfil == "adm" && $paginaAtual === "perfilPessoal.php") { ?>

              <li class="nav-item dropdown" id="barraLaranja">
                <a class="nav-link active dropdown-toggle" href="" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  <i class="bi bi-gear-fill"></i> Analytics ▾
                </a>
                <ul class="dropdown-menu nav-analytics dropdown-menu-end" aria-labelledby="navbarDropdown">
                  <li>
                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalAnalisePost" href="">Publicações por usuário</a>
                    <a class="btn-pdf" href="pdfPost.php" target="blank">PDF</a>
                  </li>
                  <li>
                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalAnaliseComent" href="">Comentários por usuário</a>
                    <a class="btn-pdf" href="pdfComent.php" target="blank">PDF</a>
                  </li>
                  <li>
                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalAnaliseLikeComent" href="">Likes em comentários</a>
                    <a class="btn-pdf" href="pdfLikeCom.php" target="blank">PDF</a>
                  </li>
                  <li>
                    <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#modalAnaliseLikePost" href="">Likes em publicações</a>
                    <a class="btn-pdf" href="pdfLikePost.php" target="blank">PDF</a>
                  </li>
                </ul>
              </li>

            <?php } ?>

            <a href="logout.php" class="btn btn-sair btn-light link-animado btn-sm">
              Sair <i class="bi bi-box-arrow-left"></i>
            </a>

            
          <?php else: ?>
            <li class="nav-item"><a class="nav-link active" href="">Compartilhe o melhor de suas experiências!</a></li>
          <?php endif; ?>
          
        </ul>
      </div>
    </div>
  </nav>
</header>


<!-- Chart Modal chart_divPost -->
<div class="modal fade" id="modalAnalisePost" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel"><i class="bi bi-pie-chart me-2"></i> Distribuição de publicações por usuário</h4>
      </div>
      <div class="modal-body">
        <div id="chart_divPost"></div>
      </div>
    </div>
  </div>
</div>

<!-- Chart Modal chart_divComent -->
<div class="modal fade" id="modalAnaliseComent" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel"><i class="bi bi-pie-chart me-2"></i> Distribuição de comentários por usuário</h4>
      </div>
      <div class="modal-body">
        <div id="chart_divComent"></div>
      </div>
    </div>
  </div>
</div>

<!-- Chart Modal chart_divLikeComent -->
<div class="modal fade" id="modalAnaliseLikeComent" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel"><i class="bi bi-pie-chart me-2"></i> Distribuição de likes em Comentários</h4>
      </div>
      <div class="modal-body">
        <div id="chart_divLikeComent"></div>
      </div>
    </div>
  </div>
</div>

<!-- Chart Modal chart_divLikePost -->
<div class="modal fade" id="modalAnaliseLikePost" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel"><i class="bi bi-pie-chart me-2"></i> Distribuição de likes em publicações</h4>
      </div>
      <div class="modal-body">
        <div id="chart_divLikePost"></div>
      </div>
    </div>
  </div>
</div>