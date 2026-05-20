<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$fornecedores = $conexao->query("SELECT * FROM fornecedor ORDER BY idfornecedor DESC");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Fornecedores</h1>
        <p>Cadastro e consulta de fornecedores do ObraFlow.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Fornecedor cadastrado com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Fornecedor excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Novo fornecedor</h2>

        <form action="../actions/salvar_fornecedor.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" name="nome" id="nome" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="cnpj" class="form-label">CNPJ</label>
                    <input type="text" name="cnpj" id="cnpj" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="telefone" class="form-label">Telefone</label>
                    <input type="text" name="telefone" id="telefone" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" id="email" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="tipo_fornecimento" class="form-label">Tipo de fornecimento</label>
                    <input type="text" name="tipo_fornecimento" id="tipo_fornecimento" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="avaliacao" class="form-label">Avaliação</label>
                    <select name="avaliacao" id="avaliacao" class="form-control">
                        <option value="">Selecione</option>
                        <option value="Bom">Bom</option>
                        <option value="Regular">Regular</option>
                        <option value="Ruim">Ruim</option>
                    </select>
                </div>

                <div class="col-md-12">
                    <label for="endereco" class="form-label">Endereço</label>
                    <input type="text" name="endereco" id="endereco" class="form-control">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar fornecedor
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Fornecedores cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>CNPJ</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Tipo</th>
                        <th>Avaliação</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($fornecedores && $fornecedores->num_rows > 0) { ?>
                        <?php while ($fornecedor = $fornecedores->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $fornecedor['idfornecedor']; ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['nome']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['cnpj']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['telefone']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['email']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['tipo_fornecimento']); ?></td>
                                <td><?php echo htmlspecialchars($fornecedor['avaliacao']); ?></td>
                                <td>
                                    <a 
                                        href="../actions/excluir_fornecedor.php?id=<?php echo $fornecedor['idfornecedor']; ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Deseja realmente excluir este fornecedor?')"
                                    >
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Nenhum fornecedor cadastrado.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>