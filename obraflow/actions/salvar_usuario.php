<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$perfil = $_POST['perfil'];
$status = $_POST['status'];

$sql = "INSERT INTO usuario 
        (nome, email, senha, perfil, status)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "sssss",
    $nome,
    $email,
    $senha,
    $perfil,
    $status
);

if ($stmt->execute()) {
    header("Location: ../pages/usuarios.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/usuarios.php?erro=1");
    exit;
}
?>