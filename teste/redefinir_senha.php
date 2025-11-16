<?php
session_start();
require_once './conexaodb/config.php';

if (!isset($_SESSION['recuperacao']) || !isset($_SESSION['autenticado_para_redefinir'])) {
    header("Location: recuperar_senha.php");
    exit;
}

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha1 = $_POST['senha_nova'];
    $senha2 = $_POST['senha_confirma'];

    if ($senha1 !== $senha2) {
        $erro = "As senhas não coincidem.";
    } else {
        $id_usuario = $_SESSION['recuperacao']['id_usuario'];
        $senha_hash = password_hash($senha1, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id_usuario = ?");
        $stmt->execute([$senha_hash, $id_usuario]);

        $sucesso = "Senha atualizada com sucesso!";
        session_destroy(); // limpar sessão para forçar novo login
        header("refresh:3;url=login.php");
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" type="text/css" href="./css/login.css">
    <link rel="stylesheet" type="text/css" href="./css/erro.css">
    <title>techbox</title>
</head>

<body>
    <?php include 'headerTop.php';  ?>
    <div class="form-container">
        <form method="POST">
            <h2>Redefinir Senha</h2>
            <?php if ($erro): ?><div class="erro-campo"><?= $erro ?></div><?php endif; ?>
            <?php if ($sucesso): ?><div class="sucesso-campo"><?= $sucesso ?></div><?php endif; ?>
            <label>Nova senha:</label>
            <input type="password" name="senha_nova" required>
            <label>Confirmar senha:</label>
            <input type="password" name="senha_confirma" required>
            <button type="submit">Atualizar Senha</button>
        </form>
    </div>
</body>

</html>