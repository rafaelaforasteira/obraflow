<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/usuarios.php?erro=1");
    exit;
}

$idusuario = $_GET['id'];

if ($idusuario == $_SESSION['usuario_id']) {
    header("Location: ../pages/usuarios.php?erro=1");
    exit;
}

$sql = "DELETE FROM usuario WHERE idusuario = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idusuario);

if ($stmt->execute()) {
    header("Location: ../pages/usuarios.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/usuarios.php?erro=1");
    exit;
}
?>