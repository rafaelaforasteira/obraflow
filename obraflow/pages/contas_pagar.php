<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$fornecedores = $conexao->query("SELECT idfornecedor, nome FROM fornecedor ORDER BY nome ASC");
$obras = $conexao->query("SELECT idobra, nome_obra FROM obra ORDER BY nome_obra ASC");

$contas = $conexao->query("
    SELECT 
        conta_pagar.*,
        fornecedor.nome AS nome_fornecedor,
        obra.nome_obra
    FROM conta_pagar
    LEFT JOIN fornecedor ON conta_pagar.idfornecedor = fornecedor.idfornecedor
    LEFT JOIN obra ON conta_pagar.idobra = obra.idobra
    ORDER BY conta_pagar.idconta_pagar DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Contas a Pagar</h1>
        <p>Controle das despesas da empresa e das obras.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Conta cadastrada com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Conta excluída com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Nova conta a pagar</h2>

        <form action="../actions/salvar_conta_pagar.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="idfornecedor" class="form-label">Fornecedor</label>
                    <select name="idfornecedor" id="idfornecedor" class="form-control">
                        <option value="">Sem fornecedor vinculado</option>

                        <?php if ($fornecedores && $fornecedores->num_rows > 0) { ?>
                            <?php while ($fornecedor = $fornecedores->fetch_assoc()) { ?>
                                <option value="<?php echo $fornecedor['idfornecedor']; ?>">
                                    <?php echo htmlspecialchars($fornecedor['nome']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="idobra" class="form-label">Obra</label>
                    <select name="idobra" id="idobra" class="form-control">
                        <option value="">Despesa geral da empresa</option>

                        <?php if ($obras && $obras->num_rows > 0) { ?>
                            <?php while ($obra = $obras->fetch_assoc()) { ?>
                                <option value="<?php echo $obra['idobra']; ?>">
                                    <?php echo htmlspecialchars($obra['nome_obra']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-12">
                    <label for="descricao" class="form-label">Descrição</label>
                    <input 
                        type="text" 
                        name="descricao" 
                        id="descricao" 
                        class="form-control" 
                        placeholder="Ex: Compra de material, serviço terceirizado, aluguel de equipamento"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label for="valor" class="form-label">Valor</label>
                    <input type="number" step="0.01" name="valor" id="valor" class="form-control" value="0" required>
                </div>

                <div class="col-md-4">
                    <label for="data_vencimento" class="form-label">Data de vencimento</label>
                    <input type="date" name="data_vencimento" id="data_vencimento" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="data_pagamento" class="form-label">Data de pagamento</label>
                    <input type="date" name="data_pagamento" id="data_pagamento" class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Em aberto">Em aberto</option>
                        <option value="Paga">Paga</option>
                        <option value="Vencida">Vencida</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar conta
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Contas cadastradas</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Descrição</th>
                        <th>Fornecedor</th>
                        <th>Obra</th>
                        <th>Valor</th>
                        <th>Vencimento</th>
                        <th>Pagamento</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($contas && $contas->num_rows > 0) { ?>
                        <?php while ($conta = $contas->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $conta['idconta_pagar']; ?></td>
                                <td><?php echo htmlspecialchars($conta['descricao']); ?></td>
                                <td>
                                    <?php 
                                        echo $conta['nome_fornecedor'] 
                                            ? htmlspecialchars($conta['nome_fornecedor']) 
                                            : "Não informado"; 
                                    ?>
                                </td>
                                <td>
                                    <?php 
                                        echo $conta['nome_obra'] 
                                            ? htmlspecialchars($conta['nome_obra']) 
                                            : "Despesa geral"; 
                                    ?>
                                </td>
                                <td>
                                    R$ <?php echo number_format($conta['valor'], 2, ',', '.'); ?>
                                </td>
                                <td><?php echo $conta['data_vencimento']; ?></td>
                                <td>
                                    <?php 
                                        echo $conta['data_pagamento'] 
                                            ? $conta['data_pagamento'] 
                                            : "-"; 
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($conta['status']); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_conta_pagar.php?id=<?php echo $conta['idconta_pagar']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir esta conta?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="9" class="text-center">
                                Nenhuma conta cadastrada.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>