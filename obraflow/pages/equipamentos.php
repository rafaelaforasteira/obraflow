<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$equipamentos = $conexao->query("SELECT * FROM equipamento ORDER BY idequipamento DESC");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Equipamentos</h1>
        <p>Cadastro e controle dos equipamentos utilizados nas obras.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Equipamento cadastrado com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Equipamento excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Novo equipamento</h2>

        <form action="../actions/salvar_equipamento.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome do equipamento</label>
                    <input type="text" name="nome" id="nome" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="disponibilidade" class="form-label">Disponibilidade</label>
                    <select name="disponibilidade" id="disponibilidade" class="form-control" required>
                        <option value="Disponível">Disponível</option>
                        <option value="Em uso">Em uso</option>
                        <option value="Em manutenção">Em manutenção</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="custo_hora" class="form-label">Custo por hora</label>
                    <input type="number" step="0.01" name="custo_hora" id="custo_hora" class="form-control" value="0">
                </div>

                <div class="col-md-12">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea name="descricao" id="descricao" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar equipamento
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Equipamentos cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Equipamento</th>
                        <th>Disponibilidade</th>
                        <th>Custo por hora</th>
                        <th>Descrição</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($equipamentos && $equipamentos->num_rows > 0) { ?>
                        <?php while ($equipamento = $equipamentos->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $equipamento['idequipamento']; ?></td>
                                <td><?php echo htmlspecialchars($equipamento['nome']); ?></td>
                                <td><?php echo htmlspecialchars($equipamento['disponibilidade']); ?></td>
                                <td>
                                    R$ <?php echo number_format($equipamento['custo_hora'], 2, ',', '.'); ?>
                                </td>
                                <td><?php echo htmlspecialchars($equipamento['descricao']); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_equipamento.php?id=<?php echo $equipamento['idequipamento']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir este equipamento?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Nenhum equipamento cadastrado.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>