<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

$idMotorista = $_SESSION['usuario_id'];

$totalRotas =
$conn->query(
"
SELECT COUNT(*) total
FROM rotas
WHERE motorista_id=$idMotorista
"
)->fetch_assoc()['total'];

$concluidas =
$conn->query(
"
SELECT COUNT(*) total
FROM rotas
WHERE motorista_id=$idMotorista
AND estado='concluida'
"
)->fetch_assoc()['total'];

$totalKg =
$conn->query(
"
SELECT
IFNULL(
SUM(r.quantidade_kg),
0
) total
FROM recolhas r
INNER JOIN rotas rot
ON r.rota_id=rot.id
WHERE rot.motorista_id=$idMotorista
"
)->fetch_assoc()['total'];

$historico =
$conn->query(
"
SELECT
rot.bairro,
r.tipo_residuo,
r.quantidade_kg,
r.data_registo
FROM recolhas r
INNER JOIN rotas rot
ON r.rota_id=rot.id
WHERE rot.motorista_id=$idMotorista
ORDER BY r.id DESC
"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Relatório do Motorista</title>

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
.page-container{
    padding-top:120px;
}

/* Cards de Estatísticas */
.stat-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    color:#fff;
    transition:.3s;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.stat-card:hover{
    transform:translateY(-5px);
}

.bg-rotas{
    background:linear-gradient(135deg,#0d6efd,#4ea5ff);
}

.bg-concluidas{
    background:linear-gradient(135deg,#198754,#3ddc84);
}

.bg-kg{
    background:linear-gradient(135deg,#fd7e14,#ffb347);
}

.stat-card .card-body{
    padding:25px;
}

.stat-card h6{
    opacity:.9;
    text-transform:uppercase;
    letter-spacing:1px;
    margin-bottom:10px;
}

.stat-card h2{
    font-size:2rem;
    font-weight:700;
    margin:0;
}

/* Tabela */
.table-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

.table-header{
    background:linear-gradient(135deg,#198754,#20c997);
    color:white;
    padding:20px;
}

.table thead th{
    background:#f8f9fa;
    font-weight:600;
    text-transform:uppercase;
    font-size:13px;
    border-bottom:2px solid #dee2e6;
}

.table tbody tr{
    transition:.3s;
}

.table tbody tr:hover{
    background:#f1f8f4;
}

.table td{
    vertical-align:middle;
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

<div class="container mt-4">

<h2>Meu Relatório</h2>

<div class="row mb-4">

<div class="col-md-4">

<div class="card">

<div class="card-body text-center">

<h6>Total de Rotas</h6>

<h2><?= $totalRotas ?></h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body text-center">

<h6>Rotas Concluídas</h6>

<h2><?= $concluidas ?></h2>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card">

<div class="card-body text-center">

<h6>Kg Recolhidos</h6>

<h2>

<?= number_format(
$totalKg,
2,
',',
'.'
) ?>

</h2>

</div>

</div>

</div>

</div>

<table class="table table-striped">

<thead>

<tr>

<th>Bairro</th>
<th>Tipo</th>
<th>Kg</th>
<th>Data</th>

</tr>

</thead>

<tbody>

<?php while($r = $historico->fetch_assoc()){ ?>

<tr>

<td><?= $r['bairro'] ?></td>
<td><?= $r['tipo_residuo'] ?></td>
<td><?= $r['quantidade_kg'] ?></td>
<td><?= $r['data_registo'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>