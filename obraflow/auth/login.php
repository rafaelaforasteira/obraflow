<?php
session_start();

if (isset($_SESSION['usuario_id'])) {
    header("Location: ../pages/dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - ObraFlow</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="login-body">

    <div class="login-container">
        <div class="login-card">
            <h1>ObraFlow</h1>
            <p>Acesse sua conta para continuar</p>

            <?php if (isset($_GET['erro'])) { ?>
                <div class="alert alert-danger">
                    E-mail ou senha inválidos.
                </div>
            <?php } ?>

            <?php if (isset($_GET['logout'])) { ?>
                <div class="alert alert-success">
                    Você saiu do sistema.
                </div>
            <?php } ?>

            <form action="validar_login.php" method="POST">
                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" id="senha" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Entrar
                </button>
            </form>
        </div>
    </div>

</body>
</html>