<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

if ($_SESSION['perfil'] != 'administrador') {
    die("Acesso negado.");
}

$sql =
"SELECT *
FROM usuarios
ORDER BY id DESC";

$usuarios =
$conn->query($sql);
?>

<!DOCTYPE html>
<html lang="pt">
<head>

<meta charset="UTF-8">

<title>Utilizadores</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Utilizadores</h2>

<a
href="cadastrar.php"
class="btn btn-success mb-3">

Novo Utilizador

</a>

<table
class="table table-bordered table-striped">

<thead>

<tr>

<th>ID</th>
<th>Nome</th>
<th>Email</th>
<th>Telefone</th>
<th>Perfil</th>

</tr>

</thead>

<tbody>

<?php while($u = $usuarios->fetch_assoc()){ ?>

<tr>

<td><?= $u['id'] ?></td>

<td><?= htmlspecialchars($u['nome']) ?></td>

<td><?= htmlspecialchars($u['email']) ?></td>

<td><?= htmlspecialchars($u['telefone']) ?></td>

<td><?= htmlspecialchars($u['perfil']) ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>