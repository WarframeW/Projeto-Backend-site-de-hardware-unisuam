<?php
date_default_timezone_set('America/Sao_Paulo');
session_start();
include 'conexaodb/config.php';

$erros_login = [];
$login_preenchido = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = trim($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';
    $login_preenchido = htmlspecialchars($login);

    if (empty($login)) {
        $erros_login['login'] = "O campo Login é obrigatório.";
    }
    if (empty($senha)) {
        $erros_login['senha'] = "O campo Senha é obrigatório.";
    }

    if (!empty($erros_login)) {
        $_SESSION['erros_login'] = $erros_login;
        $_SESSION['nome_login'] = $login_preenchido;
        header("Location: login.php");
        exit();
    }

    try {
        $stmt = $pdo->prepare("SELECT id_usuario, login, nome, cpf, senha, tipo FROM usuarios WHERE login = ?");
        $stmt->execute([$login]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        // Aqui acontece a verificação segura da senha
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_logado'] = [
                'id' => $usuario['id_usuario'],
                'login' => $usuario['login'],
                'nome' => $usuario['nome'],
                'tipo' => $usuario['tipo']
            ];

            // Log de sucesso
            $stmtLog = $pdo->prepare("INSERT INTO log(login, nome, cpf, data_log, hora_log, status, usuarios_idusuario) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmtLog->execute([
                $usuario['login'],
                $usuario['nome'],
                $usuario['cpf'],
                date('Y-m-d'),
                date('H:i:s'),
                'Login Sucesso',
                $usuario['id_usuario']
            ]);

            if ($usuario['tipo'] === 'admin') {
                header("Location: html/admin.php");
            } else {
                header("Location: html/perfil.php");
            }
            exit();
        } else {
            $_SESSION['erro_autenticacao'] = "Login ou senha inválidos.";
            $_SESSION['nome_login'] = $login_preenchido;
            header("Location: login.php");
            exit();
        }
    } catch (PDOException $e) {
        error_log("Erro no login: " . $e->getMessage());
        $_SESSION['erro_autenticacao'] = "Erro no servidor. Tente novamente mais tarde.";
        echo "Erro: " . $e->getMessage(); // Remova isso em produção
        exit();
    }
} else {
    header("Location: login.php");
    exit();
}
