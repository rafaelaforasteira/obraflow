<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idobra = $_POST['idobra'];
$descricao = $_POST['descricao'];
$valor = $_POST['valor'];
$data_servico = $_POST['data_servico'];
$status = $_POST['status'];

if ($valor == "") {
    $valor = 0;
}

$sql = "INSERT INTO servico_obra 
        (idobra, descricao, valor, data_servico, status)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "isdss",
    $idobra,
    $descricao,
    $valor,
    $data_servico,
    $status
);

if ($stmt->execute()) {
    header("Location: ../pages/servicos.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/servicos.php?erro=1");
    exit;
}
?>