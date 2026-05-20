<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

$idfornecedor = $_POST['idfornecedor'];
$idobra = $_POST['idobra'];
$descricao = $_POST['descricao'];
$valor = $_POST['valor'];
$data_vencimento = $_POST['data_vencimento'];
$data_pagamento = $_POST['data_pagamento'];
$status = $_POST['status'];

if ($idfornecedor == "") {
    $idfornecedor = null;
}

if ($idobra == "") {
    $idobra = null;
}

if ($data_pagamento == "") {
    $data_pagamento = null;
}

if ($valor == "") {
    $valor = 0;
}

$sql = "INSERT INTO conta_pagar
        (idfornecedor, idobra, descricao, valor, data_vencimento, data_pagamento, status)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conexao->prepare($sql);
$stmt->bind_param(
    "iisdsss",
    $idfornecedor,
    $idobra,
    $descricao,
    $valor,
    $data_vencimento,
    $data_pagamento,
    $status
);

if ($stmt->execute()) {
    header("Location: ../pages/contas_pagar.php?sucesso=1");
    exit;
} else {
    header("Location: ../pages/contas_pagar.php?erro=1");
    exit;
}
?>