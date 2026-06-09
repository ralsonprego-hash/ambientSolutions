<?php
session_start();

if(isset($_SESSION['usuario_id'])){
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="../assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<style>
    body{
    background-image: url('../assets/img/backround.jpeg');
    background-size: cover;      /* Fill the entire screen */
    background-position: center; /* Center the image */
    background-repeat: no-repeat;
    background-attachment: fixed;
    min-height: 100vh;
}
</style>
<body>
    <div  class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-lg border-0 rounded-4 p-4" style="max-width: 500px; width: 100%;">
            <form action="autenticar.php" method="POST">
                <h3 class="py-4 text-success">Fazer login</h3>
                <!-- Email -->
                <div class="mb-5">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-envelope-fill me-2" style="color: #198754;"></i>Email
                    </label>
                    <input type="email" name="email" class="form-control form-control-lg"
                        placeholder="Digite o seu email" required>
                </div>

                <!-- Password -->
                <div class="mb-5">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-lock-fill me-2" style="color: #198754;"></i>Palavra-passe
                    </label>
                    <input type="password" name="senha" class="form-control form-control-lg"
                        placeholder="Digite a sua palavra-passe" required>
                </div>

                <!-- Remember me -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label" for="remember">
                            Lembrar-me
                        </label>
                    </div>

                    <a href="#" class="text-decoration-none">
                        Esqueceu a senha?
                    </a>
                </div>

                <!-- Button -->
                <button type="submit" class="btn btn-success btn-lg w-100 rounded-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Entrar
                </button>

            </form>
        </div>
    </div>
</body>

</html>