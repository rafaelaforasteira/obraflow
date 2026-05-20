<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$materiais = $conexao->query("SELECT * FROM material ORDER BY idmaterial DESC");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Materiais / Estoque</h1>
        <p>Cadastro e controle dos materiais utilizados nas obras.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Material cadastrado com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Material excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Novo material</h2>

        <form action="../actions/salvar_material.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome_material" class="form-label">Nome do material</label>
                    <input type="text" name="nome_material" id="nome_material" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label for="unidade" class="form-label">Unidade</label>
                    <input type="text" name="unidade" id="unidade" class="form-control" placeholder="Ex: kg, m², un, saco">
                </div>

                <div class="col-md-3">
                    <label for="quantidade_estoque" class="form-label">Quantidade em estoque</label>
                    <input type="number" name="quantidade_estoque" id="quantidade_estoque" class="form-control" min="0" value="0">
                </div>

                <div class="col-md-4">
                    <label for="valor_unitario" class="form-label">Valor unitário</label>
                    <input type="number" step="0.01" name="valor_unitario" id="valor_unitario" class="form-control" value="0">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar material
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Materiais cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Material</th>
                        <th>Unidade</th>
                        <th>Quantidade</th>
                        <th>Valor unitário</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($materiais && $materiais->num_rows > 0) { ?>
                        <?php while ($material = $materiais->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $material['idmaterial']; ?></td>
                                <td><?php echo htmlspecialchars($material['nome_material']); ?></td>
                                <td><?php echo htmlspecialchars($material['unidade']); ?></td>
                                <td><?php echo htmlspecialchars($material['quantidade_estoque']); ?></td>
                                <td>
                                    R$ <?php echo number_format($material['valor_unitario'], 2, ',', '.'); ?>
                                </td>
                                <td>
                                    <a 
                                        href="../actions/excluir_material.php?id=<?php echo $material['idmaterial']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir este material?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Nenhum material cadastrado.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>