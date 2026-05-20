<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/clientes.php?erro=1");
    exit;
}

$idcliente = $_GET['id'];

$sql = "DELETE FROM cliente WHERE idcliente = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idcliente);

if ($stmt->execute()) {
    header("Location: ../pages/clientes.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/clientes.php?erro=1");
    exit;
}
?>