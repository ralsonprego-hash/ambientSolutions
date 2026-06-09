<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

$motoristas =
$conn->query(
"SELECT *
FROM usuarios
WHERE perfil='motorista'"
);

if($_SERVER['REQUEST_METHOD']=='POST'){

$motorista =
$_POST['motorista'];

$bairro =
$_POST['bairro'];

$quarteirao =
$_POST['quarteirao'];

$data =
$_POST['data_recolha'];

$hora =
$_POST['hora_recolha'];

$frequencia =
$_POST['frequencia'];

$sql =
"INSERT INTO rotas
(
motorista_id,
bairro,
quarteirao,
data_recolha,
hora_recolha,
frequencia
)
VALUES
(
?,?,?,?,?,?
)";

$stmt =
$conn->prepare($sql);

$stmt->bind_param(
"isssss",
$motorista,
$bairro,
$quarteirao,
$data,
$hora,
$frequencia
);

$stmt->execute();

$msg =
"Rota criada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>

<meta charset="UTF-8">

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<title>Criar Rota</title>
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

<h2>Criar Nova Rota</h2>

<?php if(isset($msg)){ ?>

<div class="alert alert-success">
<?= $msg ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label>Motorista</label>

<select
name="motorista"
class="form-select">

<?php while($m = $motoristas->fetch_assoc()){ ?>

<option
value="<?= $m['id'] ?>">

<?= $m['nome'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label>Bairro</label>

<select
name="bairro"
class="form-select">

<option>Bela Vista</option>
<option>Lixeira</option>
<option>Alto Liro</option>
<option>4 de Abril</option>
<option>Zâmbia</option>

</select>

</div>

<div class="mb-3">

<label>Quarteirão</label>

<input
type="text"
name="quarteirao"
class="form-control">

</div>

<div class="mb-3">

<label>Data</label>

<input
type="date"
name="data_recolha"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Hora</label>

<input
type="time"
name="hora_recolha"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Frequência</label>

<select
name="frequencia"
class="form-select">

<option value="semanal">
Semanal
</option>

<option value="quinzenal">
Quinzenal
</option>

</select>

</div>

<button
class="btn btn-success">

Guardar Rota

</button>
<a
href="../dashboard.php"
class="btn btn-secondary ">

Voltar

</a>


</form>


</div>

</body>
</html>