<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/obras.php?erro=1");
    exit;
}

$idobra = $_GET['id'];

$sql = "DELETE FROM obra WHERE idobra = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idobra);

if ($stmt->execute()) {
    header("Location: ../pages/obras.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/obras.php?erro=1");
    exit;
}
?>