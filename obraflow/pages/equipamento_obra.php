<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$obras = $conexao->query("SELECT idobra, nome_obra FROM obra ORDER BY nome_obra ASC");

$equipamentos = $conexao->query("
    SELECT idequipamento, nome, disponibilidade 
    FROM equipamento 
    ORDER BY nome ASC
");

$equipamentos_obra = $conexao->query("
    SELECT 
        equipamento_obra.*,
        obra.nome_obra,
        equipamento.nome AS nome_equipamento
    FROM equipamento_obra
    INNER JOIN obra ON equipamento_obra.idobra = obra.idobra
    INNER JOIN equipamento ON equipamento_obra.idequipamento = equipamento.idequipamento
    ORDER BY equipamento_obra.idequipamento_obra DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Equipamentos na Obra</h1>
        <p>Alocação e controle de equipamentos utilizados nas obras.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Equipamento vinculado à obra com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Registro excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Alocar equipamento em obra</h2>

        <form action="../actions/salvar_equipamento_obra.php" method="POST">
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
                    <label for="idequipamento" class="form-label">Equipamento</label>
                    <select name="idequipamento" id="idequipamento" class="form-control" required>
                        <option value="">Selecione um equipamento</option>

                        <?php if ($equipamentos && $equipamentos->num_rows > 0) { ?>
                            <?php while ($equipamento = $equipamentos->fetch_assoc()) { ?>
                                <option value="<?php echo $equipamento['idequipamento']; ?>">
                                    <?php echo htmlspecialchars($equipamento['nome']); ?>
                                    - <?php echo htmlspecialchars($equipamento['disponibilidade']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="data_inicio" class="form-label">Data de início</label>
                    <input type="date" name="data_inicio" id="data_inicio" class="form-control" required>
                </div>

                <div class="col-md-4">
                    <label for="data_fim" class="form-label">Data final</label>
                    <input type="date" name="data_fim" id="data_fim" class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="horas_utilizadas" class="form-label">Horas utilizadas</label>
                    <input type="number" step="0.01" name="horas_utilizadas" id="horas_utilizadas" class="form-control" value="0">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Alocar equipamento
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Equipamentos alocados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Equipamento</th>
                        <th>Data início</th>
                        <th>Data final</th>
                        <th>Horas</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($equipamentos_obra && $equipamentos_obra->num_rows > 0) { ?>
                        <?php while ($registro = $equipamentos_obra->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $registro['idequipamento_obra']; ?></td>
                                <td><?php echo htmlspecialchars($registro['nome_obra']); ?></td>
                                <td><?php echo htmlspecialchars($registro['nome_equipamento']); ?></td>
                                <td><?php echo $registro['data_inicio']; ?></td>
                                <td><?php echo $registro['data_fim']; ?></td>
                                <td><?php echo number_format($registro['horas_utilizadas'], 2, ',', '.'); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_equipamento_obra.php?id=<?php echo $registro['idequipamento_obra']; ?>" 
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
                                Nenhum equipamento alocado em obra.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>