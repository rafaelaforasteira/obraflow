<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/equipamento_obra.php?erro=1");
    exit;
}

$idequipamento_obra = $_GET['id'];

$sql_busca = "SELECT idequipamento FROM equipamento_obra WHERE idequipamento_obra = ?";
$stmt_busca = $conexao->prepare($sql_busca);
$stmt_busca->bind_param("i", $idequipamento_obra);
$stmt_busca->execute();

$resultado = $stmt_busca->get_result();
$registro = $resultado->fetch_assoc();

if (!$registro) {
    header("Location: ../pages/equipamento_obra.php?erro=1");
    exit;
}

$idequipamento = $registro['idequipamento'];

$sql = "DELETE FROM equipamento_obra WHERE idequipamento_obra = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idequipamento_obra);

if ($stmt->execute()) {
    $sql_status = "UPDATE equipamento 
                   SET disponibilidade = 'Disponível' 
                   WHERE idequipamento = ?";

    $stmt_status = $conexao->prepare($sql_status);
    $stmt_status->bind_param("i", $idequipamento);
    $stmt_status->execute();

    header("Location: ../pages/equipamento_obra.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/equipamento_obra.php?erro=1");
    exit;
}
?>