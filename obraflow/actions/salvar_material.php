<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$nome_material = $_POST['nome_material'];
$unidade = $_POST['unidade'];
$quantidade_estoque = $_POST['quantidade_estoque'];
$valor_unitario = $_POST['valor_unitario'];

if ($quantidade_estoque == "") {
    $quantidade_estoque = 0;
}

if ($valor_unitario == "") {
    $valor_unitario = 0;
}

$sql = "INSERT INTO material 
        (nome_material, unidade, quantidade_estoque, valor_unitario)
        VALUES (?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "ssid",
    $nome_material,
    $unidade,
    $quantidade_estoque,
    $valor_unitario
);

if ($stmt->execute()) {
    header("Location: ../pages/materiais.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/materiais.php?erro=1");
    exit;
}
?>