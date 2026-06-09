<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

/*
|--------------------------------------------------------------------------
| LISTAR PAGAMENTOS
|--------------------------------------------------------------------------
*/

$pagamentos = $conn->query(
"
SELECT

p.*,
c.nome cliente

FROM pagamentos p

INNER JOIN clientes c
ON p.cliente_id=c.id

ORDER BY p.id DESC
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

<title>Pagamentos</title>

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
    padding-top: 120px;
}

.card-custom{
    border: none;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,.08);
}

.card-header-custom{
    background: linear-gradient(135deg,#198754,#20c997);
    color: #fff;
    padding: 20px;
}

.card-header-custom h4{
    margin: 0;
    font-weight: 600;
}

.table{
    margin-bottom: 0;
}

.table thead th{
    background: #f8f9fa;
    color: #495057;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    text-transform: uppercase;
    font-size: 13px;
    letter-spacing: .5px;
}

.table tbody tr{
    transition: all .3s ease;
}

.table tbody tr:hover{
    background: #f1f8f4;
    transform: scale(1.01);
}

.table td{
    vertical-align: middle;
}

.badge{
    padding: 8px 12px;
    border-radius: 30px;
    font-size: 12px;
}

.btn-recibo{
    border-radius: 30px;
    padding: 6px 15px;
    font-size: 13px;
    font-weight: 500;
}

.valor{
    font-weight: bold;
    color: #198754;
}

.table-responsive{
    border-radius: 15px;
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
<a
href="../dashboard.php"
class="btn btn-secondary">

Voltar

</a>
<div class="card shadow-sm">

<div class="card-header bg-white">

<h4 class="mb-0">

Histórico de Pagamentos

</h4>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-striped">

<thead>

<tr>

<th>ID</th>
<th>Cliente</th>
<th>Valor</th>
<th>Tipo</th>
<th>Referência</th>
<th>Estado</th>
<th>Data</th>
<th>Recibo</th>


</tr>

</thead>

<tbody>

<?php while($p = $pagamentos->fetch_assoc()){ ?>

<tr>

<td>

<?= $p['id'] ?>

</td>

<td>

<?= $p['cliente'] ?>

</td>

<td>

<?= number_format(
$p['valor'],
2,
',',
'.'
) ?>

Kz

</td>

<td>

<?= $p['tipo_pagamento'] ?>

</td>

<td>

<?= $p['referencia'] ?>

</td>

<td>

<?php if($p['estado'] == 'pago'){ ?>

<span class="badge bg-success">

Pago

</span>

<?php }else{ ?>

<span class="badge bg-danger">

Pendente

</span>

<?php } ?>

</td>

<td>

<?= $p['data_pagamento'] ?>

</td>

<td>

<a
href="recibo.php?id=<?= $p['id'] ?>"
class="btn btn-sm btn-primary">

Recibo

</a>

</td>


</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>

</html>