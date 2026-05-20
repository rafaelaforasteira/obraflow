<?php
include "../includes/verifica_login.php";
include "../config/conexao.php";

if (!isset($_GET['id'])) {
    header("Location: ../pages/material_obra.php?erro=1");
    exit;
}

$idmaterial_obra = $_GET['id'];

$sql_busca = "SELECT idmaterial, quantidade_utilizada FROM material_obra WHERE idmaterial_obra = ?";
$stmt_busca = $conexao->prepare($sql_busca);
$stmt_busca->bind_param("i", $idmaterial_obra);
$stmt_busca->execute();

$resultado = $stmt_busca->get_result();
$registro = $resultado->fetch_assoc();

if (!$registro) {
    header("Location: ../pages/material_obra.php?erro=1");
    exit;
}

$sql = "DELETE FROM material_obra WHERE idmaterial_obra = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $idmaterial_obra);

if ($stmt->execute()) {
    $sql_estoque = "UPDATE material 
                    SET quantidade_estoque = quantidade_estoque + ? 
                    WHERE idmaterial = ?";
    $stmt_estoque = $conexao->prepare($sql_estoque);
    $stmt_estoque->bind_param(
        "ii",
        $registro['quantidade_utilizada'],
        $registro['idmaterial']
    );
    $stmt_estoque->execute();

    header("Location: ../pages/material_obra.php?excluido=1");
    exit;
} else {
    header("Location: ../pages/material_obra.php?erro=1");
    exit;
}
?>