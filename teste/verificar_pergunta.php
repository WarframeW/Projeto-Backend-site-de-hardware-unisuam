<?php
session_start();
require_once './conexaodb/config.php';

if (!isset($_SESSION['recuperacao']) || !isset($_SESSION['pergunta'])) {
    header("Location: recuperar_senha.php");
    exit;
}

$usuario = $_SESSION['recuperacao'];
$campo = $_SESSION['pergunta'];
$erro = '';

$perguntas = [
    'nomem' => 'Qual o nome da sua mãe?',
    'datanasc' => 'Qual a sua data de nascimento? (formato: DD-MM-AAAA)',
    'cpf' => 'Qual o seu CPF? (somente números)'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resposta = trim($_POST['resposta']);

    if ($campo === 'nomem') {
        if (strcasecmp($resposta, $usuario[$campo]) === 0) {
            $_SESSION['autenticado_para_redefinir'] = true;
            header("Location: redefinir_senha.php");
            exit;
        } else {
            $erro = "Nome da mãe incorreto.";
        }
    } elseif ($campo === 'datanasc') {
        // Converte de DD-MM-AAAA para AAAA-MM-DD
        $partes = explode('-', $resposta);
        if (count($partes) === 3) {
            $resposta_formatada = "{$partes[2]}-{$partes[1]}-{$partes[0]}"; // AAAA-MM-DD
        } else {
            $resposta_formatada = '';
        }

        if ($resposta_formatada === $usuario[$campo]) {
            $_SESSION['autenticado_para_redefinir'] = true;
            header("Location: redefinir_senha.php");
            exit;
        } else {
            $erro = "Data de nascimento incorreta.";
        }
    } elseif ($campo === 'cpf') {
        // Remove caracteres não numéricos
        $resposta = preg_replace('/\D/', '', $resposta);
        $usuario[$campo] = preg_replace('/\D/', '', $usuario[$campo]);

        if ($resposta === $usuario[$campo]) {
            $_SESSION['autenticado_para_redefinir'] = true;
            header("Location: redefinir_senha.php");
            exit;
        } else {
            $erro = "CPF incorreto.";
        }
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
    <title>techbox</title>
</head>

<body>
    <?php include 'headerTop.php';  ?>
    <div class="form-container">
        <form method="POST">
            <h2>Verificação de Segurança</h2>
            <p><?= $perguntas[$campo] ?></p>
            <?php if ($erro): ?>
                <div class="erro-campo"><?= $erro ?></div>
            <?php endif; ?>

            <?php if ($campo === 'datanasc'): ?>
                <input type="text" name="resposta" placeholder="DD-MM-AAAA" pattern="\d{2}-\d{2}-\d{4}" required>
            <?php elseif ($campo === 'cpf'): ?>
                <input type="text" name="resposta" placeholder="Somente números" pattern="\d{11}" required>
            <?php else: ?>
                <input type="text" name="resposta" required>
            <?php endif; ?>

            <button type="submit">Verificar</button>
        </form>
    </div>
</body>

</html>