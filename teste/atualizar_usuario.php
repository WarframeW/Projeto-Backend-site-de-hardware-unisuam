<?php
session_start();
require_once 'conexaodb/config.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado']['tipo'] !== 'admin') {
    header("Location: html/admin.php?aba=usuarios&erro=permissao");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_usuario'];

    try {
        $campos = [
            'nome', 'nomem', 'sexo', 'datanasc', 'cpf',
            'telefonec', 'telefonef', 'cep', 'rua', 'bairro',
            'cidade', 'uf', 'numero', 'complemento', 'login'
        ];

        $valores = [];
        $sql_campos = [];

        foreach ($campos as $campo) {
            $valores[] = $_POST[$campo] ?? null;
            $sql_campos[] = "$campo = ?";
        }

        // Verifica se a senha foi preenchida
        if (!empty($_POST['senha'])) {
            $senha_hash = password_hash($_POST['senha'], PASSWORD_DEFAULT);
            $valores[] = $senha_hash;
            $sql_campos[] = "senha = ?";
        }

        $valores[] = $id;

        $sql = "UPDATE usuarios SET " . implode(", ", $sql_campos) . " WHERE id_usuario = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($valores);

        header("Location: html/admin.php?aba=usuarios&msg=usuario_atualizado");
        exit;
    } catch (PDOException $e) {
        die("Erro ao atualizar usuário: " . $e->getMessage());
    }
} else {
    header("Location: html/admin.php?aba=usuarios&erro=metodo_invalido");
    exit;
}
