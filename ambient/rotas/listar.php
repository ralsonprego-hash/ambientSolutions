<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

$sql =
"SELECT
r.*,
u.nome motorista
FROM rotas r
INNER JOIN usuarios u
ON r.motorista_id=u.id
ORDER BY r.id DESC";

$rotas =
$conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<title>Rotas</title>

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

<h2>Rotas Criadas</h2>

<table
class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Motorista</th>
<th>Bairro</th>
<th>Quarteirão</th>
<th>Data</th>
<th>Hora</th>
<th>Estado</th>

</tr>

</thead>

<tbody>

<?php while($r = $rotas->fetch_assoc()){ ?>

<tr>

<td><?= $r['id'] ?></td>

<td><?= $r['motorista'] ?></td>

<td><?= $r['bairro'] ?></td>

<td><?= $r['quarteirao'] ?></td>

<td><?= $r['data_recolha'] ?></td>

<td><?= $r['hora_recolha'] ?></td>

<td>

<?php

if(
$r['estado']
==
'pendente'
){

echo
'<span class="badge bg-warning">Pendente</span>';

}

elseif(
$r['estado']
==
'em_curso'
){

echo
'<span class="badge bg-primary">Em Curso</span>';

}

else{

echo
'<span class="badge bg-success">Concluída</span>';

}

?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>