<?php
session_start();
$erros_login = $_SESSION['erros_login'] ?? [];
$login_preenchido = $_SESSION['nome_login'] ?? ""; // Mantém o valor preenchido no campo login
$erro_autenticacao = $_SESSION['erro_autenticacao'] ?? "";

// Limpar as sessões de erro e login
unset($_SESSION['erros_login']);
unset($_SESSION['nome_login']);
unset($_SESSION['erro_autenticacao']);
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


    <main>
        <div class="form-container">

            <form id="meuFormulario" method="POST" action="validaLogin.php">
                <?php if (!empty($erro_autenticacao)): ?>
                    <div class="erro-autenticacao"><?= $erro_autenticacao ?></div>
                <?php endif; ?>

                <label for="login">Login:</label>
                <input type="text" id="login" name="login" value="<?= htmlspecialchars($login_preenchido) ?>" autocomplete="off">
                <?php if (isset($erros_login['login'])): ?>
                    <div class="erro-campo"><?= $erros_login['login'] ?></div>
                <?php endif; ?>

                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" autocomplete="off">
                <?php if (isset($erros_login['senha'])): ?>
                    <div class="erro-campo"><?= $erros_login['senha'] ?></div>
                <?php endif; ?>

                <div class='button'>
                    <button type="submit">Enviar</button>
                    <button type="reset">Limpar</button>
                </div>
                <div>
                    <p> Não tem uma conta?
                        <a href="cadastro.php">Crie uma conta</a>
                    </p>
                    <p>
                        <a href="recuperar_senha.php">Esqueci minha senha</a>
                    </p>

                </div>
            </form>

        </div>
    </main>

</body>

</html>