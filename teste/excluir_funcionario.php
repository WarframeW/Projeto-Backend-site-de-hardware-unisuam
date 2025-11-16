<?php
session_start();
require_once 'conexaodb/config.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado']['tipo'] !== 'admin') {
    header("Location: html/admin.php?aba=funcionarios&erro=permissao");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM funcionario WHERE CODFUNCIONARIO = ?");
        $stmt->execute([$id]);

        header("Location: html/admin.php?aba=funcionarios&msg=funcionario_excluido");
        exit;
    } catch (PDOException $e) {
        die("Erro ao excluir funcionário: " . $e->getMessage());
    }
} else {
    header("Location: html/admin.php?aba=funcionarios&erro=id_invalido");
    exit;
}
