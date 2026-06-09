<?php
session_start();

require_once "../config/conexao.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] != 'cliente') {
    header("Location: ../login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

/*
|--------------------------------------------------------------------------
| DADOS DO CLIENTE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT *
    FROM clientes
    WHERE id = ?
");

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$cliente = $stmt->get_result()->fetch_assoc();

/*
|--------------------------------------------------------------------------
| TOTAL RECOLHAS
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT COUNT(*) total
    FROM recolhas
    WHERE cliente_id = ?
");

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$totalRecolhas = $stmt->get_result()->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| RECOLHAS PENDENTES
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT COUNT(*) total
    FROM recolhas
    WHERE cliente_id = ?
    AND estado = 'Pendente'
");

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$pendentes = $stmt->get_result()->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| RECOLHAS CONCLUÍDAS
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT COUNT(*) total
    FROM recolhas
    WHERE cliente_id = ?
    AND estado = 'Concluída'
");

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$concluidas = $stmt->get_result()->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| ÚLTIMAS RECOLHAS
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
    SELECT *
    FROM recolhas
    WHERE cliente_id = ?
    ORDER BY id DESC
    LIMIT 5
");

$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$ultimasRecolhas = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="pt">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Painel do Cliente</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
  <!-- Vendor CSS Files -->
  <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../assets/css/main.css" rel="stylesheet">


<style>
body{
    padding-top: 100px;
}
</style>

</head>

<body>



 


  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="../../index.html" class="logo d-flex align-items-center me-auto">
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
<div class="container mt-4">

    <h2 class="mb-4">
        Bem-vindo, <?= htmlspecialchars($cliente['nome']) ?>
    </h2>

    <div class="row">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h6>Total de Recolhas</h6>
                    <h2><?= $totalRecolhas ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h6>Recolhas Pendentes</h6>
                    <h2><?= $pendentes ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <h6>Recolhas Concluídas</h6>
                    <h2><?= $concluidas ?></h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mt-3">

        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-header">
                    Estado do Pagamento
                </div>

                <div class="card-body">

                    <?php

                    $estado = $cliente['estado_pagamento'];

                    if ($estado == 'aceite') {

                        echo '<span class="badge bg-success">Aceite</span>';

                    } elseif ($estado == 'pendente') {

                        echo '<span class="badge bg-warning text-dark">Pendente</span>';

                    } else {

                        echo '<span class="badge bg-danger">Rejeitado</span>';
                    }

                    ?>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow-sm">

                <div class="card-header">
                    Meu Perfil
                </div>

                <div class="card-body">

                    <p><strong>Nome:</strong> <?= htmlspecialchars($cliente['nome']) ?></p>

                    <p><strong>Email:</strong> <?= htmlspecialchars($cliente['email']) ?></p>

                    <p><strong>Telefone:</strong> <?= htmlspecialchars($cliente['telefone']) ?></p>

                </div>

            </div>

        </div>

    </div>

    <div class="card mt-4 shadow-sm">

        <div class="card-header">
            Últimas Recolhas
        </div>

        <div class="card-body">

            <table class="table table-striped">

                <thead>

                <tr>
                    <th>ID</th>
                    <th>Estado</th>
                </tr>

                </thead>

                <tbody>

                <?php while($r = $ultimasRecolhas->fetch_assoc()) { ?>

                    <tr>

                        <td><?= $r['id'] ?></td>

                        <td><?= htmlspecialchars($r['estado']) ?></td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>