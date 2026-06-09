<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

$sql =
"SELECT * FROM clientes
ORDER BY id DESC";

$resultado =
$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>

<meta charset="UTF-8">

<title>Clientes</title>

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

<h2>Clientes Registados</h2>

<a
href="cadastrar.php"
class="btn btn-success mb-3">

Novo Cliente

</a>
<a
href="../dashboard.php"
class="btn btn-secondary mb-3">

Voltar

</a>


<table
class="table table-bordered table-striped">

<thead>

<tr>

<th>ID</th>
<th>Nome</th>
<th>Telefone</th>
<th>Bairro</th>
<th>Tipo</th>
<th>Pagamento</th>
<th>Ações</th>

</tr>

</thead>

<tbody>

<?php while($cliente = $resultado->fetch_assoc()){ ?>

<tr>

<td><?= $cliente['id'] ?></td>

<td><?= $cliente['nome'] ?></td>

<td><?= $cliente['telefone'] ?></td>

<td><?= $cliente['bairro'] ?></td>

<td><?= $cliente['tipo_residuo'] ?></td>

<td>
    <?php if($cliente['estado_pagamento'] == 'aceite'){ ?>
        <span class="badge bg-success">Aceite</span>
    <?php } elseif($cliente['estado_pagamento'] == 'rejeitado'){ ?>
        <span class="badge bg-danger">Rejeitado</span>
    <?php } else { ?>
        <span class="badge bg-warning text-dark">Pendente</span>
    <?php } ?>
</td>

<td>

    <a href="acao_pagamento.php?id=<?= $cliente['id'] ?>&acao=aceitar"
       class="btn btn-success btn-sm">

        Aceitar

    </a>

    <a href="acao_pagamento.php?id=<?= $cliente['id'] ?>&acao=rejeitar"
       class="btn btn-danger btn-sm">

        Rejeitar

    </a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>