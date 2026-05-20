<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$usuarios = $conexao->query("SELECT * FROM usuario ORDER BY idusuario DESC");
?>

<main class="main-content">
    <div class="page-title">
        <h1>Usuários</h1>
        <p>Cadastro e controle dos usuários que acessam o ObraFlow.</p>
    </div>

    <?php if (isset($_GET['sucesso'])) { ?>
        <div class="alert alert-success">
            Usuário cadastrado com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['excluido'])) { ?>
        <div class="alert alert-success">
            Usuário excluído com sucesso.
        </div>
    <?php } ?>

    <?php if (isset($_GET['erro'])) { ?>
        <div class="alert alert-danger">
            Não foi possível concluir a operação.
        </div>
    <?php } ?>

    <div class="content-box mb-4">
        <h2 class="mb-3">Novo usuário</h2>

        <form action="../actions/salvar_usuario.php" method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" name="nome" id="nome" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" name="email" id="email" class="form-control" required>
                </div>

                <div class="col-md-6">
                    <label for="senha" class="form-label">Senha</label>
                    <input type="password" name="senha" id="senha" class="form-control" required>
                </div>

                <div class="col-md-3">
                    <label for="perfil" class="form-label">Perfil</label>
                    <select name="perfil" id="perfil" class="form-control" required>
                        <option value="Administrador">Administrador</option>
                        <option value="Gestor de Obras">Gestor de Obras</option>
                        <option value="Almoxarifado">Almoxarifado</option>
                        <option value="Financeiro">Financeiro</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="Ativo">Ativo</option>
                        <option value="Inativo">Inativo</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    Salvar usuário
                </button>
            </div>
        </form>
    </div>

    <div class="content-box">
        <h2 class="mb-3">Usuários cadastrados</h2>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($usuarios && $usuarios->num_rows > 0) { ?>
                        <?php while ($usuario = $usuarios->fetch_assoc()) { ?>
                            <tr>
                                <td><?php echo $usuario['idusuario']; ?></td>
                                <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['perfil']); ?></td>
                                <td><?php echo htmlspecialchars($usuario['status']); ?></td>
                                <td>
                                    <?php if ($usuario['idusuario'] != $_SESSION['usuario_id']) { ?>
                                        <a 
                                            href="../actions/excluir_usuario.php?id=<?php echo $usuario['idusuario']; ?>" 
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Deseja realmente excluir este usuário?')"
                                        >
                                            Excluir
                                        </a>
                                    <?php } else { ?>
                                        <span class="text-muted">Usuário atual</span>
                                    <?php } ?>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="6" class="text-center">
                                Nenhum usuário cadastrado.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include "../includes/footer.php"; ?>