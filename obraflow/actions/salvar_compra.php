<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idfornecedor = $_POST['idfornecedor'];
$idmaterial = $_POST['idmaterial'];
$idobra = $_POST['idobra'];
$data_compra = $_POST['data_compra'];
$quantidade = $_POST['quantidade'];
$valor_total = $_POST['valor_total'];
$status_recebimento = $_POST['status_recebimento'];

if ($idobra == "") {
    $idobra = null;
}

$sql = "INSERT INTO compra_material 
        (data_compra, idfornecedor, idmaterial, idobra, quantidade, valor_total, status_recebimento)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "siiiids",
    $data_compra,
    $idfornecedor,
    $idmaterial,
    $idobra,
    $quantidade,
    $valor_total,
    $status_recebimento
);

if ($stmt->execute()) {
    if ($status_recebimento == "Recebido") {
        $sql_estoque = "UPDATE material 
                        SET quantidade_estoque = quantidade_estoque + ? 
                        WHERE idmaterial = ?";
        $stmt_estoque = $conexao->prepare($sql_estoque);
        $stmt_estoque->bind_param("ii", $quantidade, $idmaterial);
        $stmt_estoque->execute();

        $tipo_movimentacao = "Entrada";
        $observacao = "Entrada registrada por compra de material.";

        $sql_movimentacao = "INSERT INTO movimentacao_estoque
                            (idmaterial, idobra, tipo_movimentacao, quantidade, data_movimentacao, observacao)
                            VALUES (?, ?, ?, ?, ?, ?)";

        $stmt_movimentacao = $conexao->prepare($sql_movimentacao);
        $stmt_movimentacao->bind_param(
            "iisiss",
            $idmaterial,
            $idobra,
            $tipo_movimentacao,
            $quantidade,
            $data_compra,
            $observacao
        );
        $stmt_movimentacao->execute();
    }

    header("Location: ../pages/compras.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/compras.php?erro=1");
    exit;
}
?>