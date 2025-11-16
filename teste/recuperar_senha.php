<?php
session_start();
require_once './conexaodb/config.php';

$erro = '';
$pergunta = '';
$responder = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);

    $stmt = $pdo->prepare("SELECT id_usuario, nomem, datanasc, cpf FROM usuarios WHERE login = ?");
    $stmt->execute([$login]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $_SESSION['recuperacao'] = $usuario;

        $opcoes = [
            'nomem' => 'Qual o nome da sua mãe?',
            'datanasc' => 'Qual a sua data de nascimento? (formato: AAAA-MM-DD)',
            'cpf' => 'Qual o seu CPF? (somente números)'
        ];

        $chave = array_rand($opcoes);
        $_SESSION['pergunta'] = $chave;

        header("Location: verificar_pergunta.php");
        exit;
    } else {
        $erro = "Login não encontrado.";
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
        <?php if ($erro): ?><div class="erro-campo"><?= $erro ?></div><?php endif; ?>
        <form method="POST">
            <h2>Recuperar Senha</h2>
            <label>Digite seu login:</label>
            <input type="text" name="login" required>
            <button type="submit">Avançar</button>
        </form>
    </div>
</body>

</html>