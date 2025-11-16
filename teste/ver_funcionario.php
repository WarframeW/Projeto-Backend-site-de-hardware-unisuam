<?php
session_start();
require_once 'conexaodb/config.php';

if (!isset($_GET['id'])) {
    echo "Funcionário não encontrado.";
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("
    SELECT f.*, d.nome AS departamento 
    FROM funcionario f 
    LEFT JOIN departamento d ON f.departamento_id = d.id 
    WHERE f.CODFUNCIONARIO = ?
");
$stmt->execute([$id]);
$funcionario = $stmt->fetch();

if (!$funcionario) {
    echo "Funcionário não encontrado.";
    exit;
}
?>

<h2>Informações do Funcionário</h2>
<ul class="list-group">
    <li class="list-group-item"><strong>Nome:</strong> <?= htmlspecialchars($funcionario['nome']) ?></li>
    <li class="list-group-item"><strong>Departamento:</strong> <?= htmlspecialchars($funcionario['departamento']) ?></li>
    <li class="list-group-item"><strong>Usuário:</strong> <?= htmlspecialchars($funcionario['usuario']) ?></li>
</ul>
<a href="?aba=funcionarios" class="btn btn-secondary mt-3">Voltar</a>
