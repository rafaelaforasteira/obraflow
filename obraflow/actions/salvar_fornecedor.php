<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$nome = $_POST['nome'];
$cnpj = $_POST['cnpj'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$endereco = $_POST['endereco'];
$tipo_fornecimento = $_POST['tipo_fornecimento'];
$avaliacao = $_POST['avaliacao'];

$sql = "INSERT INTO fornecedor 
        (nome, cnpj, telefone, email, endereco, tipo_fornecimento, avaliacao)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "sssssss",
    $nome,
    $cnpj,
    $telefone,
    $email,
    $endereco,
    $tipo_fornecimento,
    $avaliacao
);

if ($stmt->execute()) {
    header("Location: ../pages/fornecedores.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/fornecedores.php?erro=1");
    exit;
}
?>