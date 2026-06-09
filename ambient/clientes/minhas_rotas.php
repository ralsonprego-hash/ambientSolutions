<?php
session_start();
require_once "../config/conexao.php";

if (!isset($_SESSION['usuario_id']) || $_SESSION['perfil'] != 'cliente') {
    header("Location: ../login.php");
    exit;
}

$email = $_SESSION['email'];

// Buscar ID do cliente
$stmtCliente = $conn->prepare("
    SELECT id
    FROM clientes
    WHERE email = ?
");
$stmtCliente->bind_param("s", $email);
$stmtCliente->execute();
$resultCliente = $stmtCliente->get_result();
$cliente = $resultCliente->fetch_assoc();

$cliente_id = $cliente['id'];

// Buscar rotas do cliente
$stmt = $conn->prepare("
    SELECT *
    FROM rotas
    WHERE cliente_id = ?
    ORDER BY id DESC
");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$rotas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Minhas Rotas</title>
    <link href="../assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Minhas Rotas</h2>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Origem</th>
                <th>Destino</th>
                <th>Distância</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>

        <?php while($rota = $rotas->fetch_assoc()): ?>

            <tr>
                <td><?= $rota['id'] ?></td>
                <td><?= htmlspecialchars($rota['origem']) ?></td>
                <td><?= htmlspecialchars($rota['destino']) ?></td>
                <td><?= htmlspecialchars($rota['distancia']) ?></td>
                <td><?= htmlspecialchars($rota['estado']) ?></td>
            </tr>

        <?php endwhile; ?>

        </tbody>
    </table>

</div>

</body>
</html>