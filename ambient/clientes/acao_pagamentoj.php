<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

// 🔐 só utilizadores podem fazer isto
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? null;
$acao = $_GET['acao'] ?? null;

if (!$id || !$acao) {
    header("Location: listar.php");
    exit;
}

// definir estado
if ($acao == "aceitar") {
    $estado = "Aceite";
} elseif ($acao == "rejeitar") {
    $estado = "Rejeitado";
} else {
    header("Location: listar.php");
    exit;
}

// atualizar cliente

$sql = "UPDATE clientes SET estado_pagamento = ? WHERE id = ?";
$stmt = $conn->prepare($sql);

$stmt->bind_param("si", $estado, $id);
$stmt->execute();

echo "Estado: $estado<br>";
echo "ID: $id<br>";
echo "Alteradas: " . $stmt->affected_rows;
header("Location: listar.php");
exit;
?>