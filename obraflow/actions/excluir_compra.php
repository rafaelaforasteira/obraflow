<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/compras.php?erro=1");
    exit;
}

$idcompra_material = $_GET['id'];

$sql = "DELETE FROM compra_material WHERE idcompra_material = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idcompra_material);

if ($stmt->execute()) {
    header("Location: ../pages/compras.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/compras.php?erro=1");
    exit;
}
?>