<?php
require_once 'conexaodb/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $usuario = $_POST['usuario'];
    $nova_senha = $_POST['senha']; // pode estar vazia
    $departamento_id = $_POST['departamento_id'];

    try {
        if (!empty($nova_senha)) {
            // Atualiza com nova senha (hash)
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE funcionario SET nome = ?, usuario = ?, senha = ?, departamento_id = ? WHERE CODFUNCIONARIO = ?");
            $stmt->execute([$nome, $usuario, $senha_hash, $departamento_id, $id]);
        } else {
            // Atualiza sem alterar senha
            $stmt = $pdo->prepare("UPDATE funcionario SET nome = ?, usuario = ?, departamento_id = ? WHERE CODFUNCIONARIO = ?");
            $stmt->execute([$nome, $usuario, $departamento_id, $id]);
        }

        header("Location: html/admin.php?aba=funcionarios&msg=funcionario_atualizado");
        exit;
    } catch (PDOException $e) {
        die("Erro ao atualizar funcionário: " . $e->getMessage());
    }
} else {
    header("Location: html/admin.php?aba=funcionarios&erro=metodo_invalido");
    exit;
}
