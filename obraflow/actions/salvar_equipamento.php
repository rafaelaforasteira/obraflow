<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$disponibilidade = $_POST['disponibilidade'];
$custo_hora = $_POST['custo_hora'];

if ($custo_hora == "") {
    $custo_hora = 0;
}

$sql = "INSERT INTO equipamento 
        (nome, descricao, disponibilidade, custo_hora)
        VALUES (?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "sssd",
    $nome,
    $descricao,
    $disponibilidade,
    $custo_hora
);

if ($stmt->execute()) {
    header("Location: ../pages/equipamentos.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/equipamentos.php?erro=1");
    exit;
}
?>