<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/contas_pagar.php?erro=1");
    exit;
}

$idconta_pagar = $_GET['id'];

$sql = "DELETE FROM conta_pagar WHERE idconta_pagar = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idconta_pagar);

if ($stmt->execute()) {
    header("Location: ../pages/contas_pagar.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/contas_pagar.php?erro=1");
    exit;
}
?>