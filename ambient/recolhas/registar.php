<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

/*
|--------------------------------------------------------------------------
| APENAS MOTORISTAS
|--------------------------------------------------------------------------
*/

if($_SESSION['perfil'] != 'motorista'){
    die("Acesso negado.");
}

$msg = "";

$idMotorista = $_SESSION['usuario_id'];

/*
|--------------------------------------------------------------------------
| ROTAS DO MOTORISTA
|--------------------------------------------------------------------------
*/

$rotas = $conn->query("
SELECT
id,
bairro
FROM rotas
WHERE motorista_id = $idMotorista
AND estado <> 'concluida'
ORDER BY id DESC
");

/*
|--------------------------------------------------------------------------
| REGISTAR RECOLHA
|--------------------------------------------------------------------------
*/

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $rota_id = $_POST["rota_id"];
    $tipo = $_POST["tipo_residuo"];
    $kg = $_POST["quantidade_kg"];
    $obs = $_POST["observacao"];

    /*
    |--------------------------------------------------------------------------
    | VERIFICAR SE A ROTA JÁ FOI CONCLUÍDA
    |--------------------------------------------------------------------------
    */

    $verifica = $conn->query("
    SELECT estado
    FROM rotas
    WHERE id = $rota_id
    ");

    $dadosRota = $verifica->fetch_assoc();

    if($dadosRota['estado'] == 'concluida'){

        $msg = "Esta rota já foi concluída.";

    }else{

        $sql = "
        INSERT INTO recolhas
        (
            rota_id,
            tipo_residuo,
            quantidade_kg,
            observacao
        )
        VALUES
        (
            ?,?,?,?
        )";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "isds",
            $rota_id,
            $tipo,
            $kg,
            $obs
        );

        $stmt->execute();

        /*
        |--------------------------------------------------------------------------
        | CONCLUIR ROTA
        |--------------------------------------------------------------------------
        */

        $conn->query("
        UPDATE rotas
        SET estado='concluida'
        WHERE id=$rota_id
        ");

        $msg = "Recolha registada com sucesso.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Registar Recolha</title>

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

<h2>Registar Recolha</h2>

<?php if($msg!=""){ ?>

<div class="alert alert-info">
<?= $msg ?>
</div>

<?php } ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Rota
</label>

<select
name="rota_id"
class="form-select"
required>

<option value="">
Seleccione uma rota
</option>

<?php while($rota = $rotas->fetch_assoc()){ ?>

<option value="<?= $rota['id'] ?>">

<?= $rota['bairro'] ?>

</option>

<?php } ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Tipo de Resíduo
</label>

<select
name="tipo_residuo"
class="form-select"
required>

<option value="plastico">
Plástico
</option>

<option value="papelao">
Papelão
</option>

<option value="aluminio">
Alumínio
</option>

<option value="metal">
Metal
</option>

<option value="organico">
Orgânico
</option>

<option value="outro">
Outro
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Quantidade (Kg)
</label>

<input
type="number"
step="0.01"
name="quantidade_kg"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Observação
</label>

<textarea
name="observacao"
class="form-control"
rows="3"></textarea>

</div>

<button
type="submit"
class="btn btn-success">

Guardar Recolha

</button>

<a
href="../dashboard.php"
class="btn btn-secondary">

Voltar

</a>

</form>

</div>

</body>
</html>