<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

/*
|--------------------------------------------------------------------------
| ID PAGAMENTO
|--------------------------------------------------------------------------
*/

if(!isset($_GET['id'])){

    die("Pagamento não encontrado.");

}

$id = $_GET['id'];

/*
|--------------------------------------------------------------------------
| BUSCAR PAGAMENTO
|--------------------------------------------------------------------------
*/

$sql = "
SELECT

p.*,
c.nome cliente

FROM pagamentos p

INNER JOIN clientes c
ON p.cliente_id=c.id

WHERE p.id='$id'
";

$resultado = $conn->query($sql);

if($resultado->num_rows == 0){

    die("Recibo não encontrado.");

}

$p = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="pt">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Recibo</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

    background:#f5f5f5;
    padding: top 100px;

}

.recibo{

    max-width:700px;
    margin:auto;
    background:#fff;
    padding:40px;
    margin-top:40px;
    border-radius:10px;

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
  
<div class="recibo shadow">

<div class="text-center mb-4">

<h2 class="text-success">

Ambientsolutions

</h2>

<p>

Sistema de Gestão de Resíduos

</p>

</div>

<hr>

<h4 class="mb-4">

RECIBO DE PAGAMENTO

</h4>

<div class="row mb-3">

<div class="col-md-6">

<strong>Nº Recibo:</strong>

<?= $p['id'] ?>

</div>

<div class="col-md-6 text-end">

<strong>Data:</strong>

<?= $p['data_pagamento'] ?>

</div>

</div>

<hr>

<p>

<strong>Cliente:</strong>

<?= $p['cliente'] ?>

</p>

<p>

<strong>Valor:</strong>

<?= number_format(
$p['valor'],
2,
',',
'.'
) ?>

Kz

</p>

<p>

<strong>Tipo de Pagamento:</strong>

<?= $p['tipo_pagamento'] ?>

</p>

<p>

<strong>Referência:</strong>

<?= $p['referencia'] ?>

</p>

<p>

<strong>Estado:</strong>

<?php if($p['estado'] == 'pago'){ ?>

<span class="badge bg-success">

Pago

</span>

<?php }else{ ?>

<span class="badge bg-danger">

Pendente

</span>

<?php } ?>

</p>

<hr class="mt-5">

<div class="text-center">

<button
onclick="window.print()"
class="btn btn-success">

Imprimir Recibo

</button>

<a
href="listar.php"
class="btn btn-secondary">

Voltar

</a>

</div>

</div>

</body>

</html>