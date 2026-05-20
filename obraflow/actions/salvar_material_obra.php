<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idobra = $_POST['idobra'];
$idmaterial = $_POST['idmaterial'];
$quantidade_utilizada = $_POST['quantidade_utilizada'];
$fase_obra = $_POST['fase_obra'];
$data_utilizacao = $_POST['data_utilizacao'];

$consulta_estoque = "SELECT quantidade_estoque FROM material WHERE idmaterial = ?";
$stmt_estoque = $conexao->prepare($consulta_estoque);
$stmt_estoque->bind_param("i", $idmaterial);
$stmt_estoque->execute();

$resultado_estoque = $stmt_estoque->get_result();
$material = $resultado_estoque->fetch_assoc();

if (!$material) {
    header("Location: ../pages/material_obra.php?erro=1");
    exit;
}

if ($material['quantidade_estoque'] < $quantidade_utilizada) {
    header("Location: ../pages/material_obra.php?estoque=1");
    exit;
}

$sql = "INSERT INTO material_obra 
        (idobra, idmaterial, quantidade_utilizada, fase_obra, data_utilizacao)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "iiiss",
    $idobra,
    $idmaterial,
    $quantidade_utilizada,
    $fase_obra,
    $data_utilizacao
);

if ($stmt->execute()) {
    $sql_baixa = "UPDATE material 
                  SET quantidade_estoque = quantidade_estoque - ? 
                  WHERE idmaterial = ?";
    $stmt_baixa = $conexao->prepare($sql_baixa);
    $stmt_baixa->bind_param("ii", $quantidade_utilizada, $idmaterial);
    $stmt_baixa->execute();

    $tipo_movimentacao = "Saída";
    $observacao = "Saída de material registrada para obra.";

    $sql_movimentacao = "INSERT INTO movimentacao_estoque
                        (idmaterial, idobra, tipo_movimentacao, quantidade, data_movimentacao, observacao)
                        VALUES (?, ?, ?, ?, ?, ?)";

    $stmt_movimentacao = $conexao->prepare($sql_movimentacao);
    $stmt_movimentacao->bind_param(
        "iisiss",
        $idmaterial,
        $idobra,
        $tipo_movimentacao,
        $quantidade_utilizada,
        $data_utilizacao,
        $observacao
    );
    $stmt_movimentacao->execute();

    header("Location: ../pages/material_obra.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/material_obra.php?erro=1");
    exit;
}
?>