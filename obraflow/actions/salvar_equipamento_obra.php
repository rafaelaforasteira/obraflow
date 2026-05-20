<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idobra = $_POST['idobra'];
$idequipamento = $_POST['idequipamento'];
$data_inicio = $_POST['data_inicio'];
$data_fim = $_POST['data_fim'];
$horas_utilizadas = $_POST['horas_utilizadas'];

if ($data_fim == "") {
    $data_fim = null;
}

if ($horas_utilizadas == "") {
    $horas_utilizadas = 0;
}

$sql = "INSERT INTO equipamento_obra 
        (idobra, idequipamento, data_inicio, data_fim, horas_utilizadas)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "iissd",
    $idobra,
    $idequipamento,
    $data_inicio,
    $data_fim,
    $horas_utilizadas
);

if ($stmt->execute()) {
    $sql_status = "UPDATE equipamento 
                   SET disponibilidade = 'Em uso' 
                   WHERE idequipamento = ?";

    $stmt_status = $conexao->prepare($sql_status);
    $stmt_status->bind_param("i", $idequipamento);
    $stmt_status->execute();

    header("Location: ../pages/equipamento_obra.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/equipamento_obra.php?erro=1");
    exit;
}
?>