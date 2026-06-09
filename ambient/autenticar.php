<?php

session_start();
require_once "config/conexao.php";

$email = $_POST['email'];
$senha = $_POST['senha'];

// ===========================
// 1. LOGIN COMO USUÁRIO (ADMIN / FUNCIONÁRIO)
// ===========================
$sql = "SELECT * FROM usuarios WHERE email = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $usuario = $result->fetch_assoc();

    if (password_verify($senha, $usuario['senha'])) {

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nome'] = $usuario['nome'];
        $_SESSION['perfil'] = $usuario['perfil'];

        header("Location: dashboard.php");
        exit();
    }
}

// ===========================
// 2. LOGIN COMO CLIENTE
// ===========================
$sql2 = "SELECT * FROM clientes WHERE email = ? AND activo = 1";

$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("s", $email);
$stmt2->execute();

$result2 = $stmt2->get_result();

if ($result2->num_rows > 0) {

    $cliente = $result2->fetch_assoc();

    if (password_verify($senha, $cliente['senha'])) {
        $_SESSION['usuario_id'] = $cliente['id'];
        $_SESSION['cliente_id'] = $cliente['id'];
        $_SESSION['cliente_nome'] = $cliente['nome'];
        $_SESSION['cliente_email'] = $cliente['email'];
        $_SESSION['codigo_cliente'] = $cliente['codigo_cliente'];
         $_SESSION['perfil'] = ['cliente'];

        header("Location: clientes/dashboard.php");
        exit();
    }
}

// ===========================
// 3. ERRO
// ===========================
header("Location: login.php?erro=1");
exit();

?>