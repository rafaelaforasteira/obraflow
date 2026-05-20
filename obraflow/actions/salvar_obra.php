<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idcliente = $_POST['idcliente'];
$nome_obra = $_POST['nome_obra'];
$tipo_obra = $_POST['tipo_obra'];
$endereco = $_POST['endereco'];
$prazo_execucao = $_POST['prazo_execucao'];
$estagio_atual = $_POST['estagio_atual'];
$data_inicio = $_POST['data_inicio'];
$data_fim = $_POST['data_fim'];
$valor_total = $_POST['valor_total'];

if ($prazo_execucao == "") {
    $prazo_execucao = null;
}

if ($data_inicio == "") {
    $data_inicio = null;
}

if ($data_fim == "") {
    $data_fim = null;
}

if ($valor_total == "") {
    $valor_total = 0;
}

$sql = "INSERT INTO obra 
        (nome_obra, tipo_obra, endereco, prazo_execucao, estagio_atual, data_inicio, data_fim, valor_total, idcliente)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "sssssssdi",
    $nome_obra,
    $tipo_obra,
    $endereco,
    $prazo_execucao,
    $estagio_atual,
    $data_inicio,
    $data_fim,
    $valor_total,
    $idcliente
);

if ($stmt->execute()) {
    header("Location: ../pages/obras.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/obras.php?erro=1");
    exit;
}
?>