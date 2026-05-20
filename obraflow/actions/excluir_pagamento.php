<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/pagamentos.php?erro=1");
    exit;
}

$idpagamento = $_GET['id'];

$sql_busca = "SELECT idfatura FROM pagamento WHERE idpagamento = ?";
$stmt_busca = $conexao->prepare($sql_busca);
$stmt_busca->bind_param("i", $idpagamento);
$stmt_busca->execute();

$resultado_busca = $stmt_busca->get_result();
$pagamento = $resultado_busca->fetch_assoc();

if (!$pagamento) {
    header("Location: ../pages/pagamentos.php?erro=1");
    exit;
}

$idfatura = $pagamento['idfatura'];

$sql = "DELETE FROM pagamento WHERE idpagamento = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idpagamento);

if ($stmt->execute()) {
    $sql_total_pago = "SELECT SUM(valor) AS total_pago FROM pagamento WHERE idfatura = ? AND status = 'Confirmado'";
    $stmt_total_pago = $conexao->prepare($sql_total_pago);
    $stmt_total_pago->bind_param("i", $idfatura);
    $stmt_total_pago->execute();

    $resultado_pago = $stmt_total_pago->get_result();
    $dados_pago = $resultado_pago->fetch_assoc();

    $total_pago = $dados_pago['total_pago'] ?? 0;

    $sql_fatura = "SELECT valor_total FROM fatura WHERE idfatura = ?";
    $stmt_fatura = $conexao->prepare($sql_fatura);
    $stmt_fatura->bind_param("i", $idfatura);
    $stmt_fatura->execute();

    $resultado_fatura = $stmt_fatura->get_result();
    $dados_fatura = $resultado_fatura->fetch_assoc();

    if ($dados_fatura) {
        $valor_total = $dados_fatura['valor_total'];

        if ($total_pago >= $valor_total) {
            $novo_status = "Paga";
        } elseif ($total_pago > 0) {
            $novo_status = "Parcialmente paga";
        } else {
            $novo_status = "Em aberto";
        }

        $sql_atualiza = "UPDATE fatura SET status = ? WHERE idfatura = ?";
        $stmt_atualiza = $conexao->prepare($sql_atualiza);
        $stmt_atualiza->bind_param("si", $novo_status, $idfatura);
        $stmt_atualiza->execute();
    }

    header("Location: ../pages/pagamentos.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/pagamentos.php?erro=1");
    exit;
}
?>