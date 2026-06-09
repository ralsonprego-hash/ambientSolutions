<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

$sql = "
SELECT
r.id,
rot.bairro,
r.tipo_residuo,
r.quantidade_kg,
r.data_registo
FROM recolhas r
INNER JOIN rotas rot
ON r.rota_id=rot.id
ORDER BY r.id DESC
";

$dados = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<title>Recolhas</title>
<!-- Vendor CSS Files -->
  <link href="../../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../assets/css/main.css" rel="stylesheet">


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

<h2>Recolhas</h2>

<table
class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Bairro</th>
<th>Tipo</th>
<th>Kg</th>
<th>Data</th>

</tr>

</thead>

<tbody>

<?php while($r = $dados->fetch_assoc()){ ?>

<tr>

<td><?= $r['id'] ?></td>

<td><?= $r['bairro'] ?></td>

<td><?= $r['tipo_residuo'] ?></td>

<td><?= $r['quantidade_kg'] ?></td>

<td><?= $r['data_registo'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>
<a
href="../dashboard.php"
class="btn btn-secondary">

Ver Clientes

</a>
</body>
</html>