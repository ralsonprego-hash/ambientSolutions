<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

/*
|--------------------------------------------------------------------------
| GUARDAR PAGAMENTO
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $cliente_id = $_POST['cliente_id'];
    $valor = $_POST['valor'];
    $tipo = $_POST['tipo_pagamento'];
    $referencia = $_POST['referencia'];
    $estado = $_POST['estado'];

    $sql = "
    INSERT INTO pagamentos (

        cliente_id,
        valor,
        tipo_pagamento,
        referencia,
        estado

    ) VALUES (

        '$cliente_id',
        '$valor',
        '$tipo',
        '$referencia',
        '$estado'

    )
    ";

    if($conn->query($sql)){

        $mensagem = "Pagamento registado com sucesso!";

    }else{

        $erro = "Erro ao registar pagamento.";

    }

}

/*
|--------------------------------------------------------------------------
| LISTA CLIENTES
|--------------------------------------------------------------------------
*/

$clientes = $conn->query(
"
SELECT *
FROM clientes
ORDER BY nome ASC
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

<title>Registar Pagamento</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">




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

<!-- NAVBAR -->

<nav class="navbar navbar-dark bg-success">

<div class="container-fluid">

<span class="navbar-brand">

Ambientsolutions

</span>

<a
href="../dashboard.php"
class="btn btn-light">

Dashboard

</a>

</div>

</nav>

<!-- CONTAINER -->

<div class="container mt-4">

<div class="card shadow-sm">

<div class="card-header bg-white">

<h4 class="mb-0">

Registar Pagamento

</h4>

</div>

<div class="card-body">

<!-- ALERTAS -->

<?php if(isset($mensagem)){ ?>

<div class="alert alert-success">

<?= $mensagem ?>

</div>

<?php } ?>

<?php if(isset($erro)){ ?>

<div class="alert alert-danger">

<?= $erro ?>

</div>

<?php } ?>

<!-- FORM -->

<form method="POST">

<!-- CLIENTE -->

<div class="mb-3">

<label class="form-label">

Cliente

</label>

<select
name="cliente_id"
class="form-select"
required>

<option value="">

Seleccione

</option>

<?php while($c = $clientes->fetch_assoc()){ ?>

<option value="<?= $c['id'] ?>">

<?= $c['nome'] ?>

</option>

<?php } ?>

</select>

</div>

<!-- VALOR -->

<div class="mb-3">

<label class="form-label">

Valor

</label>

<input
type="number"
step="0.01"
name="valor"
class="form-control"
required>

</div>

<!-- TIPO -->

<div class="mb-3">

<label class="form-label">

Tipo de Pagamento

</label>

<select
name="tipo_pagamento"
class="form-select"
required>

<option value="Taxa de Adesão">

Taxa de Adesão

</option>

<option value="Mensalidade">

Mensalidade

</option>

<option value="Recolha Especial">

Recolha Especial

</option>

<option value="Multa">

Multa

</option>

</select>

</div>

<!-- REFERÊNCIA -->

<div class="mb-3">

<label class="form-label">

Referência

</label>

<input
type="text"
name="referencia"
class="form-control">

</div>

<!-- ESTADO -->

<div class="mb-3">

<label class="form-label">

Estado

</label>

<select
name="estado"
class="form-select">

<option value="pago">

Pago

</option>

<option value="pendente">

Pendente

</option>

</select>

</div>

<!-- BOTÃO -->

<button
type="submit"
class="btn btn-success">

Guardar Pagamento

</button>

</form>

</div>

</div>

</div>

</body>

</html>