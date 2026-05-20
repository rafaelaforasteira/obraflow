<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/materiais.php?erro=1");
    exit;
}

$idmaterial = $_GET['id'];

$sql = "DELETE FROM material WHERE idmaterial = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idmaterial);

if ($stmt->execute()) {
    header("Location: ../pages/materiais.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/materiais.php?erro=1");
    exit;
}
?>