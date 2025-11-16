<?php
session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_logado'])) {
    header("Location: ../login.php");
    exit();
}

// Verifica se o usuário é admin
if ($_SESSION['usuario_logado']['tipo'] !== 'admin') {
    echo "Acesso negado. Você não tem permissão para acessar esta página.";
    exit();
}

// Buscar todos os usuários
try {
    $stmt = $pdo->query("SELECT id_usuario, nome, login, telefonec FROM usuarios");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar usuários: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Painel do Administrador</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .menu {
            margin-bottom: 20px;
        }

        .menu a {
            margin-right: 15px;
            text-decoration: none;
            color: blue;
        }
    </style>
</head>

<body>

    <h2>Painel do Administrador</h2>
    <p>Bem-vindo, <?php echo $_SESSION['usuario_logado']['nome']; ?>!</p>

    <div class="menu">
        <a href="?aba=usuarios">Usuários</a>
        <a href="?aba=logs">Logs de Login</a>
        <a href="?aba=funcionarios">Funcionários</a>
        <a href="?aba=produtos">Produtos</a>
    </div>

    <div class="conteudo">
        <?php
        $aba = $_GET['aba'] ?? 'usuarios';

        switch ($aba) {
            case 'usuarios':
                include 'abas/usuarios.php';
                break;
            case 'logs':
                include 'abas/logs.php';
                break;
            case 'funcionarios':
                include 'abas/funcionarios.php';
                break;
            case 'produtos':
                include 'abas/produtos.php';
                break;
            default:
                echo "<p>Aba não encontrada.</p>";
        }
        ?>
    </div>

</body>

</html>