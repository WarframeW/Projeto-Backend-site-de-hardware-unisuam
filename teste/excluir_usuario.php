<?php
session_start();
require_once 'conexaodb/config.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado']['tipo'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Verifica se o usuário existe
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
        $stmt->execute([$id]);
        $usuario = $stmt->fetch();

        if ($usuario) {
            // Primeiro exclui os logs relacionados ao usuário
            $stmtLogs = $pdo->prepare("DELETE FROM log WHERE usuarios_idusuario = ?");
            $stmtLogs->execute([$id]);

            // Depois exclui o usuário
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
            $stmt->execute([$id]);

            // Redireciona com mensagem de sucesso
            header("Location: html/admin.php?aba=usuarios&msg=usuario_excluido");
            exit();
        } else {
            header("Location: html/admin.php?aba=usuarios&erro=usuario_nao_encontrado");
            exit();
        }
    } catch (PDOException $e) {
        die("Erro ao excluir usuário: " . $e->getMessage());
    }
} else {
    header("Location: html/admin.php?aba=usuarios&erro=id_invalido");
    exit();
}
