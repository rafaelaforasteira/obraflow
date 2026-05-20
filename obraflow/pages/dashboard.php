<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";
include "../includes/header.php";
include "../includes/menu.php";

$total_obras = 0;
$obras_andamento = 0;
$total_materiais = 0;
$faturas_abertas = 0;

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM obra");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_obras = $linha['total'];
}

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM obra WHERE estagio_atual = 'Em andamento'");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $obras_andamento = $linha['total'];
}

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM material");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $total_materiais = $linha['total'];
}

$resultado = $conexao->query("SELECT COUNT(*) AS total FROM fatura WHERE status = 'Em aberto'");
if ($resultado) {
    $linha = $resultado->fetch_assoc();
    $faturas_abertas = $linha['total'];
}
?>

<main class="main-content">
    <div class="page-title">
        <h1>Dashboard</h1>
        <p>Visão geral do sistema ObraFlow.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card-info">
                <span>Obras cadastradas</span>
                <h3><?php echo $total_obras; ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Obras em andamento</span>
                <h3><?php echo $obras_andamento; ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Materiais cadastrados</span>
                <h3><?php echo $total_materiais; ?></h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-info">
                <span>Faturas em aberto</span>
                <h3><?php echo $faturas_abertas; ?></h3>
            </div>
        </div>
    </div>

    <div class="content-box">
        <h2>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?>!</h2>
        <p>
            Sistema desenvolvido para auxiliar no controle de clientes, obras,
            materiais, fornecedores, equipamentos, mão de obra e financeiro.
        </p>
    </div>
</main>

<?php include "../includes/footer.php"; ?>