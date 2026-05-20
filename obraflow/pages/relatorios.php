<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$total_clientes = 0;
$total_obras = 0;
$total_materiais = 0;
$total_fornecedores = 0;
$total_faturas = 0;
$total_recebido = 0;
$total_contas_pagar = 0;
$resultado_financeiro = 0;

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM cliente");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_clientes = $linha['total'];
}

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM obra");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_obras = $linha['total'];
}

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM material");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_materiais = $linha['total'];
}

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM fornecedor");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_fornecedores = $linha['total'];
}

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM fatura");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_faturas = $linha['total'];
}

$resultado = $conexao->query("SELECT SUM(valor) AS total FROM pagamento WHERE status = 'Confirmado'");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_recebido = $linha['total'] ?? 0;
}

$resultado = $conexao->query("SELECT SUM(valor) AS total FROM conta_pagar WHERE status <> 'Cancelada'");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_contas_pagar = $linha['total'] ?? 0;
}

$resultado_financeiro = $total_recebido - $total_contas_pagar;

$obras = $conexao->query("
    SELECT 
        obra.idobra,
        obra.nome_obra,
        obra.tipo_obra,
        obra.estagio_atual,
        obra.valor_total,
        cliente.nome AS nome_cliente
    FROM obra
    INNER JOIN cliente ON obra.idcliente = cliente.idcliente
    ORDER BY obra.idobra DESC
");

$financeiro_obras = $conexao->query("
    SELECT 
        obra.idobra,
        obra.nome_obra,
        COALESCE(SUM(DISTINCT fatura.valor_total), 0) AS total_faturado,
        COALESCE((
            SELECT SUM(pagamento.valor)
            FROM pagamento
            INNER JOIN fatura f2 ON pagamento.idfatura = f2.idfatura
            WHERE f2.idobra = obra.idobra
            AND pagamento.status = 'Confirmado'
        ), 0) AS total_recebido,
        COALESCE((
            SELECT SUM(conta_pagar.valor)
            FROM conta_pagar
            WHERE conta_pagar.idobra = obra.idobra
            AND conta_pagar.status <> 'Cancelada'
        ), 0) AS total_despesas
    FROM obra
    LEFT JOIN fatura ON fatura.idobra = obra.idobra
    GROUP BY obra.idobra, obra.nome_obra
    ORDER BY obra.idobra DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Relatórios</h1>
        <p>Resumo geral das informações cadastradas no ObraFlow.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card-info">
                <span>Total de clientes</span>
                <h3><?php echo $total_clientes; ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Total de obras</span>
                <h3><?php echo $total_obras; ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Materiais cadastrados</span>
                <h3><?php echo $total_materiais; ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Fornecedores</span>
                <h3><?php echo $total_fornecedores; ?></h3>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card-info">
                <span>Faturas cadastradas</span>
                <h3><?php echo $total_faturas; ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Total recebido</span>
                <h3>R$ <?php echo number_format($total_recebido, 2, ',', '.'); ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Contas a pagar</span>
                <h3>R$ <?php echo number_format($total_contas_pagar, 2, ',', '.'); ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Resultado financeiro</span>
                <h3>R$ <?php echo number_format($resultado_financeiro, 2, ',', '.'); ?></h3>
            </div>
        </div>
    </div>

    <div class="content-box mb-4">
        <h2 class="mb-3">Relatório de obras cadastradas</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Status</th>
                        <th>Valor total</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($obras && $obras->num_rows > 0) { ?>
                        <?php while ($obra = $obras->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $obra['idobra']; ?></td>
                                <td><?php echo htmlspecialchars($obra['nome_obra']); ?></td>
                                <td><?php echo htmlspecialchars($obra['nome_cliente']); ?></td>
                                <td><?php echo htmlspecialchars($obra['tipo_obra']); ?></td>
                                <td><?php echo htmlspecialchars($obra['estagio_atual']); ?></td>
                                <td>R$ <?php echo number_format($obra['valor_total'], 2, ',', '.'); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Nenhuma obra cadastrada.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Relatório financeiro por obra</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Total faturado</th>
                        <th>Total recebido</th>
                        <th>Despesas</th>
                        <th>Resultado</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($financeiro_obras && $financeiro_obras->num_rows > 0) { ?>
                        <?php while ($obra = $financeiro_obras->fetch_assoc()) { ?>
                            <?php 
                                $resultado_obra = $obra['total_recebido'] - $obra['total_despesas']; 
                            ?>
                            <tr>
                                <td><?php echo $obra['idobra']; ?></td>
                                <td><?php echo htmlspecialchars($obra['nome_obra']); ?></td>
                                <td>R$ <?php echo number_format($obra['total_faturado'], 2, ',', '.'); ?></td>
                                <td>R$ <?php echo number_format($obra['total_recebido'], 2, ',', '.'); ?></td>
                                <td>R$ <?php echo number_format($obra['total_despesas'], 2, ',', '.'); ?></td>
                                <td>R$ <?php echo number_format($resultado_obra, 2, ',', '.'); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Nenhuma informação financeira encontrada.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>