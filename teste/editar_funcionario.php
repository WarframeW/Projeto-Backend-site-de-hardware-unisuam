<?php
session_start();
require_once 'conexaodb/config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "ID inválido.";
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM funcionario WHERE CODFUNCIONARIO = ?");
$stmt->execute([$id]);
$func = $stmt->fetch();

if (!$func) {
    echo "Funcionário não encontrado.";
    exit;
}

$stmtDepto = $pdo->query("SELECT * FROM departamento");
$departamentos = $stmtDepto->fetchAll();
?>

<h2>Editar Funcionário</h2>
<form action="../atualizar_funcionario.php" method="POST">
    <input type="hidden" name="id" value="<?= $func['CODFUNCIONARIO'] ?>">
    <div class="mb-3">
        <label>Nome:</label>
        <input type="text" name="nome" class="form-control" value="<?= $func['nome'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Departamento:</label>
        <select name="departamento_id" class="form-select" required>
            <?php foreach ($departamentos as $dep): ?>
                <option value="<?= $dep['id'] ?>" <?= $dep['id'] == $func['departamento_id'] ? 'selected' : '' ?>>
                    <?= $dep['nome'] ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Usuário:</label>
        <input type="text" name="usuario" class="form-control" value="<?= $func['usuario'] ?>" required>
    </div>

    <div class="mb-3">
        <label>Senha:</label>
        <input type="password" name="senha" class="form-control" value="<?= $func['senha'] ?>" required>
    </div>

    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
    <a href="?aba=funcionarios" class="btn btn-secondary">Cancelar</a>
</form>
