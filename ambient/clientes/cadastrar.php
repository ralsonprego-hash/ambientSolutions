<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";
$perfil = $_SESSION['perfil'];

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $codigo_cliente = trim($_POST['codigo_cliente']);
    $nome           = trim($_POST['nome']);
    $telefone       = trim($_POST['telefone']);
    $email          = trim($_POST['email']);
    $senha          = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $bairro         = trim($_POST['bairro']);
    $tipo_residuo   = trim($_POST['tipo_residuo']);
    $perfil = "cliente";

    $sql = "
    INSERT INTO clientes
    (
        codigo_cliente,
        nome,
        telefone,
        email,
        senha,
        bairro,
        tipo_residuo,
        estado_pagamento,
        activo
        perfil
    )
    VALUES
    (
        ?, ?, ?, ?, ?, ?, ?, 'Pendente', 1,?
    )
    ";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Erro SQL: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssss",
        $codigo_cliente,
        $nome,
        $telefone,
        $email,
        $senha,
        $bairro,
        $tipo_residuo,
        $perfil
    );

    if ($stmt->execute()) {

        $mensagem = "Cliente registado com sucesso!";

    } else {

        $mensagem = "Erro ao registar: " . $stmt->error;

    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>

<meta charset="UTF-8">

<title>Novo Cliente</title>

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

<h2>Registo de Cliente</h2>

<?php if(isset($mensagem)){ ?>

<div class="alert alert-success">
    <?= $mensagem ?>
</div>

<?php } ?>



<form method="POST">

<div class="mb-3">

<label>Nome Completo</label>

<input
type="text"
name="nome"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Telefone</label>

<input
type="text"
name="telefone"
class="form-control">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email"
class="form-control">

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

<label>Tipo de Resíduo</label>

<select
name="tipo_residuo"
class="form-select">

<option value="domestico">
Doméstico
</option>

<option value="empresarial">
Empresarial
</option>

<option value="reciclavel">
Reciclável
</option>

<option value="perigoso">
Perigoso
</option>

</select>

</div>
<div class="mb-3">
    <label class="form-label">Código do Cliente</label>
    <input type="text"
           name="codigo_cliente"
           class="form-control"
           required>
</div>

<div class="mb-3">
    <label class="form-label">Palavra-passe</label>
    <input type="password"
           name="senha"
           class="form-control"
           required>
</div>

<button
class="btn btn-success">

Guardar Cliente

</button>

<a
href="listar.php"
class="btn btn-secondary">

Ver Clientes

</a>
<a
href="../dashboard.php"
class="btn btn-secondary ">

Voltar

</a>



</form>


</div>


</body>
</html>