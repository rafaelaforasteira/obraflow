<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$obras = $conexao->query("SELECT idobra, nome_obra FROM obra ORDER BY nome_obra ASC");

$servicos = $conexao->query("
    SELECT 
        servico_obra.*,
        obra.nome_obra
    FROM servico_obra
    INNER JOIN obra ON servico_obra.idobra = obra.idobra
    ORDER BY servico_obra.idservico_obra DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Serviços da Obra</h1>
        <p>Registro dos serviços executados em cada obra.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Serviço cadastrado com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Serviço excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Novo serviço</h2>

        <form action="../actions/salvar_servico.php" method="POST">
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
                    <label for="data_servico" class="form-label">Data do serviço</label>
                    <input type="date" name="data_servico" id="data_servico" class="form-control" required>
                </div>

                <div class="col-md-12">
                    <label for="descricao" class="form-label">Descrição do serviço</label>
                    <input 
                        type="text" 
                        name="descricao" 
                        id="descricao" 
                        class="form-control" 
                        placeholder="Ex: Pintura, instalação elétrica, acabamento"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label for="valor" class="form-label">Valor</label>
                    <input type="number" step="0.01" name="valor" id="valor" class="form-control" value="0">
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Pendente">Pendente</option>
                        <option value="Em andamento">Em andamento</option>
                        <option value="Concluído">Concluído</option>
                        <option value="Cancelado">Cancelado</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar serviço
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Serviços cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Descrição</th>
                        <th>Data</th>
                        <th>Valor</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($servicos && $servicos->num_rows > 0) { ?>
                        <?php while ($servico = $servicos->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $servico['idservico_obra']; ?></td>
                                <td><?php echo htmlspecialchars($servico['nome_obra']); ?></td>
                                <td><?php echo htmlspecialchars($servico['descricao']); ?></td>
                                <td><?php echo $servico['data_servico']; ?></td>
                                <td>
                                    R$ <?php echo number_format($servico['valor'], 2, ',', '.'); ?>
                                </td>
                                <td><?php echo htmlspecialchars($servico['status']); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_servico.php?id=<?php echo $servico['idservico_obra']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir este serviço?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Nenhum serviço cadastrado.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>