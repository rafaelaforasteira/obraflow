<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$nome = $_POST['nome'];
$cpf = $_POST['cpf'];
$cargo = $_POST['cargo'];
$telefone = $_POST['telefone'];
$salario = $_POST['salario'];
$custo_hora = $_POST['custo_hora'];

if ($salario == "") {
    $salario = 0;
}

if ($custo_hora == "") {
    $custo_hora = 0;
}

$sql = "INSERT INTO funcionario 
        (nome, cpf, cargo, salario, telefone, custo_hora)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "sssdsd",
    $nome,
    $cpf,
    $cargo,
    $salario,
    $telefone,
    $custo_hora
);

if ($stmt->execute()) {
    header("Location: ../pages/funcionarios.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/funcionarios.php?erro=1");
    exit;
}
?>