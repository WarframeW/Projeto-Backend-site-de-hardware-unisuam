<?php
require_once 'conexaodb/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $usuario = $_POST['usuario'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT); // ✅ Aqui aplica o hash
    $departamento_id = $_POST['departamento_id'];

    try {
        $stmt = $pdo->prepare("INSERT INTO funcionario (nome, usuario, senha, departamento_id) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome, $usuario, $senha, $departamento_id]);

        header("Location: html/admin.php?aba=funcionarios&msg=funcionario_adicionado");
        exit;
    } catch (PDOException $e) {
        die("Erro ao adicionar funcionário: " . $e->getMessage());
    }
} else {
    header("Location: html/admin.php?aba=funcionarios&erro=metodo_invalido");
    exit;
}
