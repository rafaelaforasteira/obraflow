<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$nome = $_POST['nome'];
$cpf_cnpj = $_POST['cpf_cnpj'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$endereco = $_POST['endereco'];

$sql = "INSERT INTO cliente (nome, cpf_cnpj, telefone, email, endereco)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("sssss", $nome, $cpf_cnpj, $telefone, $email, $endereco);

if ($stmt->execute()) {
    header("Location: ../pages/clientes.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/clientes.php?erro=1");
    exit;
}
?>