<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/faturas.php?erro=1");
    exit;
}

$idfatura = $_GET['id'];

$sql = "DELETE FROM fatura WHERE idfatura = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idfatura);

if ($stmt->execute()) {
    header("Location: ../pages/faturas.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/faturas.php?erro=1");
    exit;
}
?>