<?php
session_start();
require_once '../conexaodb/config.php';

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_logado']['id'];
$senha_atual = $_POST['senha_atual'];
$nova_senha = $_POST['nova_senha'];
$confirmar_senha = $_POST['confirmar_senha'];

if ($nova_senha !== $confirmar_senha) {
    die("As senhas novas não coincidem.");
}

// Buscar senha atual do banco
$stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id_usuario = ?");
$stmt->execute([$id_usuario]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$usuario || !password_verify($senha_atual, $usuario['senha'])) {
    die("Senha atual incorreta.");
}

// Atualizar com nova senha criptografada
$senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id_usuario = ?");
$stmt->execute([$senha_hash, $id_usuario]);

header("Location: perfil.php?aba=dados");
exit;
