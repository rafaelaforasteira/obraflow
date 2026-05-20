<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$obras = $conexao->query("SELECT idobra, nome_obra FROM obra ORDER BY nome_obra ASC");
$materiais = $conexao->query("SELECT idmaterial, nome_material, quantidade_estoque, unidade FROM material ORDER BY nome_material ASC");

$materiais_obra = $conexao->query("
    SELECT 
        material_obra.*,
        obra.nome_obra,
        material.nome_material,
        material.unidade
    FROM material_obra
    INNER JOIN obra ON material_obra.idobra = obra.idobra
    INNER JOIN material ON material_obra.idmaterial = material.idmaterial
    ORDER BY material_obra.idmaterial_obra DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Materiais usados na obra</h1>
        <p>Registro de materiais utilizados em cada obra.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Material vinculado à obra com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Registro excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['estoque'])) { ?>
        <div class="alert alert-warning">
            Não há quantidade suficiente em estoque para essa saída.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Registrar material utilizado</h2>

        <form action="../actions/salvar_material_obra.php" method="POST">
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
                    <label for="idmaterial" class="form-label">Material</label>
                    <select name="idmaterial" id="idmaterial" class="form-control" required>
                        <option value="">Selecione um material</option>

                        <?php if ($materiais && $materiais->num_rows > 0) { ?>
                            <?php while ($material = $materiais->fetch_assoc()) { ?>
                                <option value="<?php echo $material['idmaterial']; ?>">
                                    <?php echo htmlspecialchars($material['nome_material']); ?>
                                    - Estoque: <?php echo $material['quantidade_estoque']; ?>
                                    <?php echo htmlspecialchars($material['unidade']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="quantidade_utilizada" class="form-label">Quantidade utilizada</label>
                    <input type="number" name="quantidade_utilizada" id="quantidade_utilizada" class="form-control" min="1" required>
                </div>

                <div class="col-md-4">
                    <label for="fase_obra" class="form-label">Fase da obra</label>
                    <input type="text" name="fase_obra" id="fase_obra" class="form-control" placeholder="Ex: Fundação, Acabamento">
                </div>

                <div class="col-md-4">
                    <label for="data_utilizacao" class="form-label">Data de utilização</label>
                    <input type="date" name="data_utilizacao" id="data_utilizacao" class="form-control" required>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Registrar material
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Materiais registrados nas obras</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Material</th>
                        <th>Quantidade</th>
                        <th>Fase</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($materiais_obra && $materiais_obra->num_rows > 0) { ?>
                        <?php while ($registro = $materiais_obra->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $registro['idmaterial_obra']; ?></td>
                                <td><?php echo htmlspecialchars($registro['nome_obra']); ?></td>
                                <td><?php echo htmlspecialchars($registro['nome_material']); ?></td>
                                <td>
                                    <?php echo $registro['quantidade_utilizada']; ?>
                                    <?php echo htmlspecialchars($registro['unidade']); ?>
                                </td>
                                <td><?php echo htmlspecialchars($registro['fase_obra']); ?></td>
                                <td><?php echo $registro['data_utilizacao']; ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_material_obra.php?id=<?php echo $registro['idmaterial_obra']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir este registro?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Nenhum material registrado em obra.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>