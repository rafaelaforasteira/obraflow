<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$obras = $conexao->query("SELECT idobra, nome_obra FROM obra ORDER BY nome_obra ASC");
$funcionarios = $conexao->query("SELECT idfuncionario, nome, cargo FROM funcionario ORDER BY nome ASC");

$equipes_obra = $conexao->query("
    SELECT 
        equipe_obra.*,
        obra.nome_obra,
        funcionario.nome AS nome_funcionario
    FROM equipe_obra
    INNER JOIN obra ON equipe_obra.idobra = obra.idobra
    INNER JOIN funcionario ON equipe_obra.idfuncionario = funcionario.idfuncionario
    ORDER BY equipe_obra.idequipe_obra DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Mão de Obra na Obra</h1>
        <p>Alocação de funcionários nas obras cadastradas.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Funcionário vinculado à obra com sucesso.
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
        <h2 class="mb-3">Alocar funcionário em obra</h2>

        <form action="../actions/salvar_equipe_obra.php" method="POST">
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
                    <label for="idfuncionario" class="form-label">Funcionário</label>
                    <select name="idfuncionario" id="idfuncionario" class="form-control" required>
                        <option value="">Selecione um funcionário</option>

                        <?php if ($funcionarios && $funcionarios->num_rows > 0) { ?>
                            <?php while ($funcionario = $funcionarios->fetch_assoc()) { ?>
                                <option value="<?php echo $funcionario['idfuncionario']; ?>">
                                    <?php echo htmlspecialchars($funcionario['nome']); ?>
                                    <?php if (!empty($funcionario['cargo'])) { ?>
                                        - <?php echo htmlspecialchars($funcionario['cargo']); ?>
                                    <?php } ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="funcao_na_obra" class="form-label">Função na obra</label>
                    <input 
                        type="text" 
                        name="funcao_na_obra" 
                        id="funcao_na_obra" 
                        class="form-control" 
                        placeholder="Ex: Pedreiro, Servente, Pintor"
                    >
                </div>

                <div class="col-md-6">
                    <label for="horas_trabalhadas" class="form-label">Horas trabalhadas</label>
                    <input 
                        type="number" 
                        step="0.01" 
                        name="horas_trabalhadas" 
                        id="horas_trabalhadas" 
                        class="form-control" 
                        value="0"
                    >
                </div>

                <div class="col-md-6">
                    <label for="data_inicio" class="form-label">Data de início</label>
                    <input type="date" name="data_inicio" id="data_inicio" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="data_fim" class="form-label">Data final</label>
                    <input type="date" name="data_fim" id="data_fim" class="form-control">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Alocar funcionário
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Funcionários alocados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Funcionário</th>
                        <th>Função</th>
                        <th>Horas</th>
                        <th>Data início</th>
                        <th>Data final</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($equipes_obra && $equipes_obra->num_rows > 0) { ?>
                        <?php while ($registro = $equipes_obra->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $registro['idequipe_obra']; ?></td>
                                <td><?php echo htmlspecialchars($registro['nome_obra']); ?></td>
                                <td><?php echo htmlspecialchars($registro['nome_funcionario']); ?></td>
                                <td><?php echo htmlspecialchars($registro['funcao_na_obra']); ?></td>
                                <td><?php echo number_format($registro['horas_trabalhadas'], 2, ',', '.'); ?></td>
                                <td><?php echo $registro['data_inicio']; ?></td>
                                <td><?php echo $registro['data_fim']; ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_equipe_obra.php?id=<?php echo $registro['idequipe_obra']; ?>" 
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
                            <td colspan="8" class="text-center">
                                Nenhum funcionário alocado em obra.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>