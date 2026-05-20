<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$obras = $conexao->query("SELECT idobra, nome_obra FROM obra ORDER BY nome_obra ASC");

$faturas = $conexao->query("
    SELECT 
        fatura.*,
        obra.nome_obra
    FROM fatura
    INNER JOIN obra ON fatura.idobra = obra.idobra
    ORDER BY fatura.idfatura DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Faturas</h1>
        <p>Controle de faturas geradas para as obras.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Fatura cadastrada com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Fatura excluída com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Nova fatura</h2>

        <form action="../actions/salvar_fatura.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="idobra" class="form-label">Obra</label>
                    <select name="idobra" id="idobra" class="form-control" required>
                        <option value="">Selecione uma obra</option>

                        <?php if ($obras && $obras->num_rows > 0) { ?>
                            <?php while ($obra = $obras->fetch_assoc()) { ?>
                                <option value="<?php echo $obra['idobra']; ?>">
                                    <?php echo htmlspecialchars($obra['nome_obra']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="data_emissao" class="form-label">Data de emissão</label>
                    <input type="date" name="data_emissao" id="data_emissao" class="form-control" required>
                </div>

                <div class="col-md-12">
                    <label for="descricao" class="form-label">Descrição</label>
                    <input 
                        type="text" 
                        name="descricao" 
                        id="descricao" 
                        class="form-control" 
                        placeholder="Ex: Fatura referente à etapa de acabamento"
                        required
                    >
                </div>

                <div class="col-md-4">
                    <label for="valor_total" class="form-label">Valor total</label>
                    <input type="number" step="0.01" name="valor_total" id="valor_total" class="form-control" value="0" required>
                </div>

                <div class="col-md-4">
                    <label for="vencimento" class="form-label">Vencimento</label>
                    <input type="date" name="vencimento" id="vencimento" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Em aberto">Em aberto</option>
                        <option value="Parcialmente paga">Parcialmente paga</option>
                        <option value="Paga">Paga</option>
                        <option value="Vencida">Vencida</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar fatura
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Faturas cadastradas</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Descrição</th>
                        <th>Emissão</th>
                        <th>Vencimento</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($faturas && $faturas->num_rows > 0) { ?>
                        <?php while ($fatura = $faturas->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $fatura['idfatura']; ?></td>
                                <td><?php echo htmlspecialchars($fatura['nome_obra']); ?></td>
                                <td><?php echo htmlspecialchars($fatura['descricao']); ?></td>
                                <td><?php echo $fatura['data_emissao']; ?></td>
                                <td><?php echo $fatura['vencimento']; ?></td>
                                <td>
                                    R$ <?php echo number_format($fatura['valor_total'], 2, ',', '.'); ?>
                                </td>
                                <td><?php echo htmlspecialchars($fatura['status']); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_fatura.php?id=<?php echo $fatura['idfatura']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir esta fatura?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Nenhuma fatura cadastrada.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>