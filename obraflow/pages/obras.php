<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$clientes = $conexao->query("SELECT idcliente, nome FROM cliente ORDER BY nome ASC");

$obras = $conexao->query("
    SELECT 
        obra.*, 
        cliente.nome AS nome_cliente
    FROM obra
    INNER JOIN cliente ON obra.idcliente = cliente.idcliente
    ORDER BY obra.idobra DESC
");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Obras</h1>
        <p>Cadastro e acompanhamento das obras do ObraFlow.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Obra cadastrada com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Obra excluída com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Nova obra</h2>

        <form action="../actions/salvar_obra.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="idcliente" class="form-label">Cliente</label>
                    <select name="idcliente" id="idcliente" class="form-control" required>
                        <option value="">Selecione um cliente</option>

                        <?php if ($clientes && $clientes->num_rows > 0) { ?>
                            <?php while ($cliente = $clientes->fetch_assoc()) { ?>
                                <option value="<?php echo $cliente['idcliente']; ?>">
                                    <?php echo htmlspecialchars($cliente['nome']); ?>
                                </option>
                            <?php } ?>
                        <?php } ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="nome_obra" class="form-label">Nome da obra</label>
                    <input type="text" name="nome_obra" id="nome_obra" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="tipo_obra" class="form-label">Tipo da obra</label>
                    <input type="text" name="tipo_obra" id="tipo_obra" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="endereco" class="form-label">Endereço</label>
                    <input type="text" name="endereco" id="endereco" class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="prazo_execucao" class="form-label">Prazo de execução</label>
                    <input type="date" name="prazo_execucao" id="prazo_execucao" class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="data_inicio" class="form-label">Data de início</label>
                    <input type="date" name="data_inicio" id="data_inicio" class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="data_fim" class="form-label">Data final</label>
                    <input type="date" name="data_fim" id="data_fim" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="estagio_atual" class="form-label">Estágio atual</label>
                    <select name="estagio_atual" id="estagio_atual" class="form-control">
                        <option value="Planejada">Planejada</option>
                        <option value="Em andamento">Em andamento</option>
                        <option value="Pausada">Pausada</option>
                        <option value="Finalizada">Finalizada</option>
                        <option value="Cancelada">Cancelada</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="valor_total" class="form-label">Valor total</label>
                    <input type="number" step="0.01" name="valor_total" id="valor_total" class="form-control">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar obra
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Obras cadastradas</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Obra</th>
                        <th>Cliente</th>
                        <th>Tipo</th>
                        <th>Estágio</th>
                        <th>Início</th>
                        <th>Fim</th>
                        <th>Valor</th>
                        <th>Ações</th>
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
                                <td><?php echo $obra['data_inicio']; ?></td>
                                <td><?php echo $obra['data_fim']; ?></td>
                                <td>
                                    R$ <?php echo number_format($obra['valor_total'], 2, ',', '.'); ?>
                                </td>
                                <td>
                                    <a 
                                        href="../actions/excluir_obra.php?id=<?php echo $obra['idobra']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir esta obra?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="9" class="text-center">
                                Nenhuma obra cadastrada.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>