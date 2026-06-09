<?php

require_once "../config/sessao.php";
require_once "../config/conexao.php";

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

if ($acao == "aceitar") {
    $estado = "aceite";
} elseif ($acao == "rejeitar") {
    $estado = "rejeitado";
} else {
    header("Location: listar.php");
    exit;
}

/* Atualizar estado do cliente */

$sql = "UPDATE clientes SET estado_pagamento = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $estado, $id);
$stmt->execute();

/* Se foi aceite/pago, criar utilizador */

if ($acao == "aceitar") {

    $sqlCliente = "
        SELECT nome, email, telefone, senha
        FROM clientes
        WHERE id = ?
    ";

    $stmtCliente = $conn->prepare($sqlCliente);
    $stmtCliente->bind_param("i", $id);
    $stmtCliente->execute();

    $cliente = $stmtCliente->get_result()->fetch_assoc();

    if ($cliente) {

        /* verificar se já existe */

        $sqlExiste = "SELECT id FROM usuarios WHERE email = ?";
        $stmtExiste = $conn->prepare($sqlExiste);
        $stmtExiste->bind_param("s", $cliente['email']);
        $stmtExiste->execute();

        if ($stmtExiste->get_result()->num_rows == 0) {

            $perfil = "cliente";

            $sqlUsuario = "
                INSERT INTO usuarios
                (
                    nome,
                    email,
                    telefone,
                    senha,
                    perfil
                )
                VALUES
                (
                    ?, ?, ?, ?, ?
                )
            ";

            $stmtUsuario = $conn->prepare($sqlUsuario);

            $stmtUsuario->bind_param(
                "sssss",
                $cliente['nome'],
                $cliente['email'],
                $cliente['telefone'],
                $cliente['senha'],
                $perfil
            );

            $stmtUsuario->execute();
        }
    }
}

header("Location: listar.php");
exit;