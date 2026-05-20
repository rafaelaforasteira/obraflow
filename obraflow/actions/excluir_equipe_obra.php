<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/equipe_obra.php?erro=1");
    exit;
}

$idequipe_obra = $_GET['id'];

$sql = "DELETE FROM equipe_obra WHERE idequipe_obra = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idequipe_obra);

if ($stmt->execute()) {
    header("Location: ../pages/equipe_obra.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/equipe_obra.php?erro=1");
    exit;
}
?>