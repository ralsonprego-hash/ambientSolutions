
<?php

require_once "config/sessao.php";
require_once "config/conexao.php";
$perfil = $_SESSION['perfil'];
/*
|--------------------------------------------------------------------------
| TOTAL DE CLIENTES
|--------------------------------------------------------------------------
*/

$totalClientes = $conn->query(
"
SELECT COUNT(*) total
FROM clientes
"
)->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| TOTAL DE ROTAS
|--------------------------------------------------------------------------
*/

$totalRotas = $conn->query(
"
SELECT COUNT(*) total
FROM rotas
"
)->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| TOTAL DE RECOLHAS
|--------------------------------------------------------------------------
*/

$totalRecolhas = $conn->query(
"
SELECT COUNT(*) total
FROM recolhas
"
)->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| TOTAL KG
|--------------------------------------------------------------------------
*/

$totalKg = $conn->query(
"
SELECT
IFNULL(
SUM(quantidade_kg),
0
) total
FROM recolhas
"
)->fetch_assoc()['total'];

/*
|--------------------------------------------------------------------------
| GRÁFICO RESÍDUOS
|--------------------------------------------------------------------------
*/

$graficoTipos = $conn->query(
"
SELECT
tipo_residuo,
SUM(quantidade_kg) total
FROM recolhas
GROUP BY tipo_residuo
"
);

$labelsTipos = [];
$valoresTipos = [];

while($g = $graficoTipos->fetch_assoc()){

    $labelsTipos[] = $g['tipo_residuo'];
    $valoresTipos[] = $g['total'];

}

/*
|--------------------------------------------------------------------------
| GRÁFICO MENSAL
|--------------------------------------------------------------------------
*/

$graficoMensal = $conn->query(
"
SELECT
MONTH(data_registo) mes,
SUM(quantidade_kg) total
FROM recolhas
GROUP BY MONTH(data_registo)
ORDER BY MONTH(data_registo)
"
);

$meses = [];
$valoresMensais = [];

while($m = $graficoMensal->fetch_assoc()){

    $meses[] = "Mês ".$m['mes'];
    $valoresMensais[] = $m['total'];

}

/*
|--------------------------------------------------------------------------
| RANKING MOTORISTAS
|--------------------------------------------------------------------------
*/

$ranking = $conn->query(
"
SELECT
u.nome,
IFNULL(SUM(r.quantidade_kg),0) total
FROM usuarios u
LEFT JOIN rotas rot
ON u.id=rot.motorista_id
LEFT JOIN recolhas r
ON rot.id=r.rota_id
WHERE u.perfil='motorista'
GROUP BY u.id
ORDER BY total DESC
LIMIT 5
"
);

/*
|--------------------------------------------------------------------------
| ÚLTIMAS RECOLHAS
|--------------------------------------------------------------------------
*/

$ultimas = $conn->query(
"
SELECT
rot.bairro,
r.tipo_residuo,
r.quantidade_kg,
r.data_registo
FROM recolhas r
INNER JOIN rotas rot
ON r.rota_id=rot.id
ORDER BY r.id DESC
LIMIT 5
"
);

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
  <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../assets/css/main.css" rel="stylesheet">

</head>

<style>

body{

    background:#f5f6fa;
     padding-top: 150px;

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

<body >



  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="index.html" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="../assets/img/logo.png" alt="">
        <h1 class="sitename">AmbientSolutions</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="../#hero" class="active">Home<br></a></li>
          <li><a href="../#about">Sobre nós</a></li>
          <li><a href="../#services">Serviços</a></li>
          <li><a href="../#portfolio">Portfólio</a></li>
          <li><a href="../#team">Equipe</a></li>
          <li><a href="">Recolha</a></li>
          <li><a href="../#contact">Contactos</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

       <a class="btn-getstarted flex-md-shrink-0" href="logout.php">Terminar Sessão</a>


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

<?= is_array($_SESSION['perfil'])
    ? 'cliente'
    : ucfirst($_SESSION['perfil']); ?>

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
<?php if($perfil != 'cliente'){ ?>

<!-- cartões administrativos -->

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

<?php } ?>

<!-- KG -->

<div class="col-md-3">

<div class="card shadow-sm h-100">

<div class="card-body text-center">

<h6 class="text-muted">

Kg Recolhidos

</h6>

<h2 class="text-danger">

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

<!-- CONTEÚDO -->

<div class="row">

<!-- MENU -->

<div class="col-md-3 mb-4">

<div class="list-group shadow-sm">

<a
href="dashboard.php"
class="list-group-item list-group-item-action active">

Dashboard

</a>
<!--ADMINISTRADOR-->

<?php if($perfil == 'administrador'){ ?>

<a href="clientes/cadastrar.php"
class="list-group-item list-group-item-action">
Novo Cliente
</a>

<a href="clientes/listar.php"
class="list-group-item list-group-item-action">
Clientes
</a>

<a href="rotas/criar.php"
class="list-group-item list-group-item-action">
Criar Rota
</a>

<a href="usuarios/cadastrar.php"
class="list-group-item list-group-item-action">
Utilizadores
</a>

<a href="pagamentos/listar.php"
class="list-group-item list-group-item-action">
Pagamentos
</a>

<?php } ?>

<!--MENU OPERADOR-->

<?php if($perfil == 'operador'){ ?>

<a href="clientes/cadastrar.php"
class="list-group-item list-group-item-action">
Novo Cliente
</a>

<a href="clientes/listar.php"
class="list-group-item list-group-item-action">
Clientes
</a>

<a href="rotas/criar.php"
class="list-group-item list-group-item-action">
Criar Rota </a>


<a href="pagamentos/listar.php"
class="list-group-item list-group-item-action">
Pagamentos
</a>

<?php } ?>

<!--MENU MOTORISTA-->

<?php if($perfil == 'motorista'){ ?>

<a href="rotas/minhas_rotas.php"
class="list-group-item list-group-item-action">
Minhas Rotas
</a>

<a href="recolhas/registar.php"
class="list-group-item list-group-item-action">
Registar Recolha
</a>

<a href="motorista/relatorio.php"
class="list-group-item list-group-item-action">
Meu Relatório
</a>

<?php } ?>

<?php if($perfil == 'cliente'){ ?>

<a href="clientes/dashboard.php"
class="list-group-item list-group-item-action">
Meu Painel
</a>

<a href="#minhas_recolhas.php"
class="list-group-item list-group-item-action">
Minhas Recolhas
</a>

<a href="#perfil.php"
class="list-group-item list-group-item-action">
Meu Perfil
</a>

<?php } ?>

</div>

</div>

<!-- ÁREA PRINCIPAL -->

<div class="col-md-9">

<!-- PAINEL -->

<div class="card shadow-sm mb-4">

<div class="card-header bg-white">

Painel Principal

</div>

<div class="card-body">

<p>

Bem-vindo ao sistema de gestão de resíduos da

<strong>

Ambientsolutions

</strong>.

</p>

<p>

Utilize o menu lateral para gerir o sistema.

</p>

</div>

</div>
<?php if($perfil != 'cliente'){ ?>


<?php if($perfil != 'motorista'){ ?>

<!-- GRÁFICOS -->

<div class="row g-4">

<!-- GRÁFICO TIPOS -->

<div class="col-md-6">

<div class="card shadow-sm">

<div class="card-header bg-white">

Resíduos por Tipo

</div>

<div class="card-body">

<canvas id="graficoTipos"></canvas>

</div>

</div>

</div>

<!-- GRÁFICO MENSAL -->

<div class="col-md-6">

<div class="card shadow-sm">

<div class="card-header bg-white">

Recolhas Mensais

</div>

<div class="card-body">

<canvas id="graficoMensal"></canvas>

</div>

</div>

</div>

</div>

<!-- RANKING -->

<div class="card shadow-sm mt-4">

<div class="card-header bg-white">

Ranking de Motoristas

</div>

<div class="card-body">

<table class="table table-striped">

<thead>

<tr>

<th>Motorista</th>
<th>Kg Recolhidos</th>

</tr>

</thead>

<tbody>

<?php while($rk = $ranking->fetch_assoc()){ ?>

<tr>

<td>

<?= $rk['nome'] ?>

</td>

<td>

<?= number_format(
$rk['total'],
2,
',',
'.'
) ?>

Kg

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<!-- ÚLTIMAS RECOLHAS -->

<div class="card shadow-sm mt-4">

<div class="card-header bg-white">

Últimas Recolhas

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>Bairro</th>
<th>Tipo</th>
<th>Kg</th>
<th>Data</th>

</tr>

</thead>

<tbody>

<?php while($u = $ultimas->fetch_assoc()){ ?>

<tr>

<td>

<?= $u['bairro'] ?>

</td>

<td>

<?= $u['tipo_residuo'] ?>

</td>

<td>

<?= number_format(
$u['quantidade_kg'],
2,
',',
'.'
) ?>

Kg

</td>

<td>

<?= $u['data_registo'] ?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</div>

</div>
<?php } ?>
<!-- cartões administrativos -->

<?php } ?>
<!-- CHART JS -->

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/*
|--------------------------------------------------------------------------
| GRÁFICO RESÍDUOS
|--------------------------------------------------------------------------
*/

new Chart(
document.getElementById('graficoTipos'),
{

type:'pie',

data:{

labels:
<?= json_encode($labelsTipos) ?>,

datasets:[{

data:
<?= json_encode($valoresTipos) ?>,

borderWidth:1

}]

},

options:{

responsive:true

}

}
);

/*
|--------------------------------------------------------------------------
| GRÁFICO MENSAL
|--------------------------------------------------------------------------
*/

new Chart(
document.getElementById('graficoMensal'),
{

type:'bar',

data:{

labels:
<?= json_encode($meses) ?>,

datasets:[{

label:'Kg Recolhidos',

data:
<?= json_encode($valoresMensais) ?>,

borderWidth:1

}]

},

options:{

responsive:true,

scales:{

y:{

beginAtZero:true

}

}

}

}
);

</script>

<script src="js/script.js"></script>

</body>

</html>
```
