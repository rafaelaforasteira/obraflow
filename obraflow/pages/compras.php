<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$fornecedores = $conexao->query("SELECT idfornecedor, nome FROM fornecedor ORDER BY nome ASC");
$materiais = $conexao->query("SELECT idmaterial, nome_material FROM material ORDER BY nome_material ASC");
$obras = $conexao->query("SELECT idobra, nome_obra FROM obra ORDER BY nome_obra ASC");

$compras = $conexao->query("
    SELECT 
        compra_material.*,
        fornecedor.nome AS nome_fornecedor,
        material.nome_material,
        obra.nome_obra
    FROM compra_material
    INNER JOIN fornecedor ON compra_material.idfornecedor = fornecedor.idfornecedor
    INNER JOIN material ON compra_material.idmaterial = material.idmaterial
    LEFT JOIN obra ON compra_material.idobra = obra.idobra
    ORDER BY compra_material.idcompra_material DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Compras de Materiais</h1>
        <p>Registro de compras realizadas com fornecedores.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Compra cadastrada com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Compra excluída com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Nova compra</h2>

        <form action="../actions/salvar_compra.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="idfornecedor" class="form-label">Fornecedor</label>
                    <select name="idfornecedor" id="idfornecedor" class="form-control" required>
                        <option value="">Selecione um fornecedor</option>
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
                    <label for="idmaterial" class="form-label">Material</label>
                    <select name="idmaterial" id="idmaterial" class="form-control" required>
                        <option value="">Selecione um material</option>
                        <?php if ($materiais && $materiais->num_rows > 0) { ?>
                            <?php while ($material = $materiais->fetch_assoc()) { ?>
                                <option value="<?php echo $material['idmaterial']; ?>">
                                    <?php echo htmlspecialchars($material['nome_material']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="idobra" class="form-label">Obra</label>
                    <select name="idobra" id="idobra" class="form-control">
                        <option value="">Compra para estoque geral</option>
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
                    <label for="data_compra" class="form-label">Data da compra</label>
                    <input type="date" name="data_compra" id="data_compra" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="quantidade" class="form-label">Quantidade</label>
                    <input type="number" name="quantidade" id="quantidade" class="form-control" min="1" required>
                </div>

                <div class="col-md-4">
                    <label for="valor_total" class="form-label">Valor total</label>
                    <input type="number" step="0.01" name="valor_total" id="valor_total" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="status_recebimento" class="form-label">Status</label>
                    <select name="status_recebimento" id="status_recebimento" class="form-control" required>
                        <option value="Pendente">Pendente</option>
                        <option value="Recebido">Recebido</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar compra
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Compras cadastradas</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Data</th>
                        <th>Fornecedor</th>
                        <th>Material</th>
                        <th>Obra</th>
                        <th>Quantidade</th>
                        <th>Valor total</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($compras && $compras->num_rows > 0) { ?>
                        <?php while ($compra = $compras->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $compra['idcompra_material']; ?></td>
                                <td><?php echo $compra['data_compra']; ?></td>
                                <td><?php echo htmlspecialchars($compra['nome_fornecedor']); ?></td>
                                <td><?php echo htmlspecialchars($compra['nome_material']); ?></td>
                                <td>
                                    <?php 
                                        echo $compra['nome_obra'] 
                                            ? htmlspecialchars($compra['nome_obra']) 
                                            : "Estoque geral"; 
                                    ?>
                                </td>
                                <td><?php echo $compra['quantidade']; ?></td>
                                <td>R$ <?php echo number_format($compra['valor_total'], 2, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars($compra['status_recebimento']); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_compra.php?id=<?php echo $compra['idcompra_material']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir esta compra?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="9" class="text-center">
                                Nenhuma compra cadastrada.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>