<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$faturas = $conexao->query("
    SELECT 
        fatura.idfatura,
        fatura.descricao,
        fatura.valor_total,
        fatura.status,
        obra.nome_obra
    FROM fatura
    INNER JOIN obra ON fatura.idobra = obra.idobra
    ORDER BY fatura.idfatura DESC
");

$pagamentos = $conexao->query("
    SELECT 
        pagamento.*,
        fatura.descricao AS descricao_fatura,
        obra.nome_obra
    FROM pagamento
    INNER JOIN fatura ON pagamento.idfatura = fatura.idfatura
    INNER JOIN obra ON fatura.idobra = obra.idobra
    ORDER BY pagamento.idpagamento DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Pagamentos</h1>
        <p>Registro de pagamentos recebidos das faturas.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Pagamento cadastrado com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Pagamento excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Novo pagamento</h2>

        <form action="../actions/salvar_pagamento.php" method="POST">
            <div class="row g-3">
                <div class="col-md-12">
                    <label for="idfatura" class="form-label">Fatura</label>
                    <select name="idfatura" id="idfatura" class="form-control" required>
                        <option value="">Selecione uma fatura</option>

                        <?php if ($faturas && $faturas->num_rows > 0) { ?>
                            <?php while ($fatura = $faturas->fetch_assoc()) { ?>
                                <option value="<?php echo $fatura['idfatura']; ?>">
                                    #<?php echo $fatura['idfatura']; ?> -
                                    <?php echo htmlspecialchars($fatura['nome_obra']); ?> -
                                    <?php echo htmlspecialchars($fatura['descricao']); ?> -
                                    R$ <?php echo number_format($fatura['valor_total'], 2, ',', '.'); ?> -
                                    <?php echo htmlspecialchars($fatura['status']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="data_pagamento" class="form-label">Data do pagamento</label>
                    <input type="date" name="data_pagamento" id="data_pagamento" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="valor" class="form-label">Valor pago</label>
                    <input type="number" step="0.01" name="valor" id="valor" class="form-control" value="0" required>
                </div>

                <div class="col-md-4">
                    <label for="forma_pagamento" class="form-label">Forma de pagamento</label>
                    <select name="forma_pagamento" id="forma_pagamento" class="form-control" required>
                        <option value="Dinheiro">Dinheiro</option>
                        <option value="Pix">Pix</option>
                        <option value="Cartão">Cartão</option>
                        <option value="Boleto">Boleto</option>
                        <option value="Transferência">Transferência</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status do pagamento</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Confirmado">Confirmado</option>
                        <option value="Pendente">Pendente</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar pagamento
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Pagamentos cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Fatura</th>
                        <th>Data</th>
                        <th>Valor</th>
                        <th>Forma</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($pagamentos && $pagamentos->num_rows > 0) { ?>
                        <?php while ($pagamento = $pagamentos->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $pagamento['idpagamento']; ?></td>
                                <td><?php echo htmlspecialchars($pagamento['nome_obra']); ?></td>
                                <td><?php echo htmlspecialchars($pagamento['descricao_fatura']); ?></td>
                                <td><?php echo $pagamento['data_pagamento']; ?></td>
                                <td>
                                    R$ <?php echo number_format($pagamento['valor'], 2, ',', '.'); ?>
                                </td>
                                <td><?php echo htmlspecialchars($pagamento['forma_pagamento']); ?></td>
                                <td><?php echo htmlspecialchars($pagamento['status']); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_pagamento.php?id=<?php echo $pagamento['idpagamento']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir este pagamento?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Nenhum pagamento cadastrado.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>