<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

/*
|--------------------------------------------------------------------------
| TOTAL DE CLIENTES
|--------------------------------------------------------------------------
*/
$totalClientes = $conn->query(
    "SELECT COUNT(*) total FROM clientes"
)->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| TOTAL DE ROTAS
|--------------------------------------------------------------------------
*/
$totalRotas = $conn->query(
    "SELECT COUNT(*) total FROM rotas"
)->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| TOTAL DE RECOLHAS
|--------------------------------------------------------------------------
*/
$totalRecolhas = $conn->query(
    "SELECT COUNT(*) total FROM recolhas"
)->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| TOTAL DE KG RECOLHIDOS
|--------------------------------------------------------------------------
*/
$totalKg = $conn->query(
    "SELECT IFNULL(SUM(quantidade_kg),0) total FROM recolhas"
)->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="pt">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Dashboard - Ambientsolutions</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        rel="stylesheet"
        href="css/style.css">


  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="#" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../assets/css/main.css" rel="stylesheet">

</head>

<style>

body{

    background:#f5f6fa;
    padding-top: 150px:

}

.card{

    border:none;
    border-radius:12px;

}

.card-header{

    font-weight:600;

}

.list-group-item.active{

    background:#198754;
    border-color:#198754;

}

.table th{

    background:#f8f9fa;

}

</style>

</head>

<body>



  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="../../assets/img/logo.png" alt="">
        <h1 class="sitename">AmbientSolutions</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="../../#hero" class="active">Home<br></a></li>
          <li><a href="../../#about">Sobre nós</a></li>
          <li><a href="../../#services">Serviços</a></li>
          <li><a href="../../#portfolio">Portfólio</a></li>
          <li><a href="../../#team">Equipe</a></li>
          <li><a href="">Recolha</a></li>
          <li><a href="../../#contact">Contactos</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

       <a class="btn-getstarted flex-md-shrink-0" href="../logout.php">Terminar Sessão</a>


    </div>
  </header>

        <!-- CARTÕES -->

        <div class="row g-3 mb-4">

            <!-- PERFIL -->

            <div class="col-md-3">

                <div class="card shadow-sm h-100">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Perfil
                        </h6>

                        <h4 class="text-dark">

                            <?= ucfirst($_SESSION['perfil']); ?>

                        </h4>

                    </div>

                </div>

            </div>

            <!-- CLIENTES -->

            <div class="col-md-2">

                <div class="card shadow-sm h-100">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Clientes
                        </h6>

                        <h2 class="text-primary">

                            <?= $totalClientes ?>

                        </h2>

                    </div>

                </div>

            </div>

            <!-- ROTAS -->

            <div class="col-md-2">

                <div class="card shadow-sm h-100">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Rotas
                        </h6>

                        <h2 class="text-success">

                            <?= $totalRotas ?>

                        </h2>

                    </div>

                </div>

            </div>

            <!-- RECOLHAS -->

            <div class="col-md-2">

                <div class="card shadow-sm h-100">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Recolhas
                        </h6>

                        <h2 class="text-warning">

                            <?= $totalRecolhas ?>

                        </h2>

                    </div>

                </div>

            </div>

            <!-- KG -->

            <div class="col-md-3">

                <div class="card shadow-sm h-100">

                    <div class="card-body text-center">

                        <h6 class="text-muted">
                            Kg Recolhidos
                        </h6>

                        <h2 class="text-danger">

                            <?= number_format($totalKg, 2, ',', '.') ?>

                        </h2>

                    </div>

                </div>

            </div>

        </div>

        <!-- CONTEÚDO -->

        <div class="row">

            <!-- MENU -->

            <div class="col-md-3 mb-4">

                <div class="list-group shadow-sm">

                    <a
                        href="../dashboard.php"
                        class="list-group-item list-group-item-action active">
                        Dashboard
                    </a>

                    <a
                        href="../clientes/cadastrar.php"
                        class="list-group-item list-group-item-action">
                        Novo Cliente
                    </a>

                    <a
                        href="../clientes/listar.php"
                        class="list-group-item list-group-item-action">
                        Clientes
                    </a>

                    <a
                        href="../rotas/criar.php"
                        class="list-group-item list-group-item-action">
                        Criar Rota
                    </a>

                    <a
                        href="../rotas/listar.php"
                        class="list-group-item list-group-item-action">
                        Rotas
                    </a>

                    <a
                        href="../usuarios/cadastrar.php"
                        class="list-group-item list-group-item-action">
                        Utilizadores
                    </a>


                    <a
                        href="../recolhas/listar.php"
                        class="list-group-item list-group-item-action">
                        Histórico de Recolhas
                    </a>

                </div>

            </div>

            <!-- ÁREA PRINCIPAL -->

            <div class="col-md-9">

                <div class="card shadow-sm">

                    <div class="card-header bg-white">

                        <h5 class="mb-0">
                            Painel Principal
                        </h5>

                    </div>

                    <div class="card-body">

                        <p class="mb-0">

                            Bem-vindo ao sistema de gestão de resíduos da
                            <strong>Ambientsolutions</strong>.

                        </p>

                        <p class="mt-3">

                            Utilize o menu lateral para:

                        </p>

                        <ul>

                            <li>Gerir clientes</li>

                            <li>Criar e acompanhar rotas</li>

                            <li>Registar recolhas</li>

                            <li>Gerir utilizadores</li>

                            <li>Consultar estatísticas do sistema</li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="js/script.js"></script>

</body>

</html>