<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idobra = $_POST['idobra'];
$idfuncionario = $_POST['idfuncionario'];
$funcao_na_obra = $_POST['funcao_na_obra'];
$horas_trabalhadas = $_POST['horas_trabalhadas'];
$data_inicio = $_POST['data_inicio'];
$data_fim = $_POST['data_fim'];

if ($horas_trabalhadas == "") {
    $horas_trabalhadas = 0;
}

if ($data_fim == "") {
    $data_fim = null;
}

$sql = "INSERT INTO equipe_obra 
        (idobra, idfuncionario, funcao_na_obra, horas_trabalhadas, data_inicio, data_fim)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "iisdss",
    $idobra,
    $idfuncionario,
    $funcao_na_obra,
    $horas_trabalhadas,
    $data_inicio,
    $data_fim
);

if ($stmt->execute()) {
    header("Location: ../pages/equipe_obra.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/equipe_obra.php?erro=1");
    exit;
}
?>