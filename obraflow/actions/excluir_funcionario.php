<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/funcionarios.php?erro=1");
    exit;
}

$idfuncionario = $_GET['id'];

$sql = "DELETE FROM funcionario WHERE idfuncionario = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idfuncionario);

if ($stmt->execute()) {
    header("Location: ../pages/funcionarios.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/funcionarios.php?erro=1");
    exit;
}
?>