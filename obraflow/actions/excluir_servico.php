<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/servicos.php?erro=1");
    exit;
}

$idservico_obra = $_GET['id'];

$sql = "DELETE FROM servico_obra WHERE idservico_obra = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idservico_obra);

if ($stmt->execute()) {
    header("Location: ../pages/servicos.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/servicos.php?erro=1");
    exit;
}
?>