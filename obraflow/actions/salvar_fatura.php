<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idobra = $_POST['idobra'];
$descricao = $_POST['descricao'];
$valor_total = $_POST['valor_total'];
$data_emissao = $_POST['data_emissao'];
$vencimento = $_POST['vencimento'];
$status = $_POST['status'];

if ($valor_total == "") {
    $valor_total = 0;
}

$sql = "INSERT INTO fatura 
        (idobra, descricao, valor_total, data_emissao, vencimento, status)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "isdsss",
    $idobra,
    $descricao,
    $valor_total,
    $data_emissao,
    $vencimento,
    $status
);

if ($stmt->execute()) {
    header("Location: ../pages/faturas.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/faturas.php?erro=1");
    exit;
}
?>