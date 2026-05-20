<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/fornecedores.php?erro=1");
    exit;
}

$idfornecedor = $_GET['id'];

$sql = "DELETE FROM fornecedor WHERE idfornecedor = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idfornecedor);

if ($stmt->execute()) {
    header("Location: ../pages/fornecedores.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/fornecedores.php?erro=1");
    exit;
}
?>