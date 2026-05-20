<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$funcionarios = $conexao->query("SELECT * FROM funcionario ORDER BY idfuncionario DESC");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Mão de Obra / Funcionários</h1>
        <p>Cadastro e controle dos profissionais envolvidos nas obras.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Funcionário cadastrado com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Funcionário excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Novo funcionário</h2>

        <form action="../actions/salvar_funcionario.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" name="nome" id="nome" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="cpf" class="form-label">CPF</label>
                    <input type="text" name="cpf" id="cpf" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="cargo" class="form-label">Cargo/Função</label>
                    <input type="text" name="cargo" id="cargo" class="form-control" placeholder="Ex: Pedreiro, Servente, Pintor">
                </div>

                <div class="col-md-6">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input type="text" name="telefone" id="telefone" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="salario" class="form-label">Salário</label>
                    <input type="number" step="0.01" name="salario" id="salario" class="form-control" value="0">
                </div>

                <div class="col-md-6">
                    <label for="custo_hora" class="form-label">Custo por hora</label>
                    <input type="number" step="0.01" name="custo_hora" id="custo_hora" class="form-control" value="0">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar funcionário
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Funcionários cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CPF</th>
                        <th>Cargo</th>
                        <th>Telefone</th>
                        <th>Salário</th>
                        <th>Custo/hora</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($funcionarios && $funcionarios->num_rows > 0) { ?>
                        <?php while ($funcionario = $funcionarios->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $funcionario['idfuncionario']; ?></td>
                                <td><?php echo htmlspecialchars($funcionario['nome']); ?></td>
                                <td><?php echo htmlspecialchars($funcionario['cpf']); ?></td>
                                <td><?php echo htmlspecialchars($funcionario['cargo']); ?></td>
                                <td><?php echo htmlspecialchars($funcionario['telefone']); ?></td>
                                <td>
                                    R$ <?php echo number_format($funcionario['salario'], 2, ',', '.'); ?>
                                </td>
                                <td>
                                    R$ <?php echo number_format($funcionario['custo_hora'], 2, ',', '.'); ?>
                                </td>
                                <td>
                                    <a 
                                        href="../actions/excluir_funcionario.php?id=<?php echo $funcionario['idfuncionario']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir este funcionário?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Nenhum funcionário cadastrado.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>