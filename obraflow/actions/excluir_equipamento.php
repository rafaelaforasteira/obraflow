<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/equipamentos.php?erro=1");
    exit;
}

$idequipamento = $_GET['id'];

$sql = "DELETE FROM equipamento WHERE idequipamento = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idequipamento);

if ($stmt->execute()) {
    header("Location: ../pages/equipamentos.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/equipamentos.php?erro=1");
    exit;
}
?>