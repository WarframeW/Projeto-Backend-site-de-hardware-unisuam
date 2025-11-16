<?php
session_start();
require_once '../conexaodb/config.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_logado']) || !is_array($_SESSION['usuario_logado'])) {
    header("Location: ../login.php");
    exit;
}

$id_usuario = $_SESSION['usuario_logado']['id'];
$aba = isset($_GET['aba']) ? $_GET['aba'] : 'dados';

// Atualiza dados se formulário do modal foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['salvar_dados'])) {
    $telefonec = $_POST['telefonec'];
    $telefonef = $_POST['telefonef'];
    $cep       = $_POST['cep'];
    $rua       = $_POST['rua'];
    $bairro    = $_POST['bairro'];
    $cidade    = $_POST['cidade'];
    $uf        = $_POST['uf'];
    $numero    = $_POST['numero'];
    $complemento = $_POST['complemento'];

    try {
        $stmt = $pdo->prepare("UPDATE usuarios SET telefonec = ?, telefonef = ?, cep = ?, rua = ?, bairro = ?, cidade = ?, uf = ?, numero = ?, complemento = ? WHERE id_usuario = ?");
        $stmt->execute([$telefonec, $telefonef, $cep, $rua, $bairro, $cidade, $uf, $numero, $complemento, $id_usuario]);

        header("Location: perfil.php?aba=dados&sucesso=1");
        exit;
    } catch (PDOException $e) {
        die("Erro ao atualizar dados: " . $e->getMessage());
    }
}





if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_login'])) {
    $login_antigo = $_POST['login_antigo'];
    $login_novo = $_POST['login_novo'];

    $stmt = $pdo->prepare("SELECT login FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $usuario_atual = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario_atual) {
        die("Usuário não encontrado.");
    }

    if ($login_antigo !== $usuario_atual['login']) {
        echo "<script>alert('Login atual incorreto.');</script>";
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios SET login = ? WHERE id_usuario = ?");
        $stmt->execute([$login_novo, $id_usuario]);
        echo "<script>alert('Login atualizado com sucesso!'); location.href='perfil.php?aba=dados';</script>";
        exit;
    }
}







// Busca os dados do usuário
try {
    $stmt = $pdo->prepare("SELECT nome, nomem, sexo, datanasc, cpf, telefonec, telefonef, cep, rua, bairro, cidade, uf, numero, complemento, login FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        die("Usuário não encontrado.");
    }
} catch (PDOException $e) {
    die("Erro ao buscar dados: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['alterar_senha'])) {
    $senha_antiga = $_POST['senha_antiga'];
    $senha_nova = $_POST['senha_nova'];
    $senha_confirma = $_POST['senha_confirma'];

    $stmt = $pdo->prepare("SELECT senha FROM usuarios WHERE id_usuario = ?");
    $stmt->execute([$id_usuario]);
    $usuario_atual = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario_atual) {
        die("Usuário não encontrado.");
    }

    if (!password_verify($senha_antiga, $usuario_atual['senha'])) {
        echo "<script>alert('Senha atual incorreta.');</script>";
    } elseif ($senha_nova !== $senha_confirma) {
        echo "<script>alert('Nova senha e confirmação não coincidem.');</script>";
    } else {
        $senha_nova_hash = password_hash($senha_nova, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios SET senha = ? WHERE id_usuario = ?");
        $stmt->execute([$senha_nova_hash, $id_usuario]);

        echo "<script>alert('Senha atualizada com sucesso!'); location.href='perfil.php?aba=dados';</script>";
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" type="text/css" href="../css/perfil.css" />
    <title>techbox</title>
</head>

<body>
    <header>
        <section class="top-header">
            <div class="interface">
                <div class="title">
                    <img src="../img/Logo_Warfeni.png" style="width: 3rem; height: 3rem;" alt="" />
                    <a href="../html/index.php">TECHBOX</a>
                </div>
                <div class="icons">
                    <a href="<?= isset($_SESSION['usuario_logado']['id']) ? 'perfil.php' : '../login.php'; ?>">
                        <button><i class="bi bi-person"></i></button>
                    </a>
                    <a href="../html/atendimento.php"><button><i class="bi bi-telephone"></i></button></a>
                    <a href="../html/favorito.php"><button><i class="bi bi-heart"></i></button></a>
                    <a href="../html/carrinho.php"><button><i class="bi bi-cart"></i></button></a>
                </div>
            </div>
        </section>
    </header>

    <main>
        <nav>
            <a href="?aba=dados" class="<?= $aba == 'dados' ? 'active' : '' ?>">Dados Pessoais</a>
            <a href="?aba=favoritos" class="<?= $aba == 'favoritos' ? 'active' : '' ?>">Favoritos</a>
            <a href="?aba=carrinho" class="<?= $aba == 'carrinho' ? 'active' : '' ?>">Carrinho</a>
            <a href="?aba=compras" class="<?= $aba == 'compras' ? 'active' : '' ?>">Compras</a>
            <a href="../logout.php" class="logout" style="color: red; font-weight: bold;">Sair</a>
        </nav>

        <?php if ($aba == 'dados'): ?>
            <h2>Dados Pessoais</h2>
            <?php
            $nomes_amigaveis = [
                'nome' => 'Nome Completo',
                'nomem' => 'Nome da Mãe',
                'sexo' => 'Sexo',
                'datanasc' => 'Data de Nascimento',
                'cpf' => 'CPF',
                'telefonec' => 'Telefone Celular',
                'telefonef' => 'Telefone Fixo',
                'cep' => 'CEP',
                'rua' => 'Rua',
                'bairro' => 'Bairro',
                'cidade' => 'Cidade',
                'uf' => 'UF',
                'numero' => 'Número',
                'complemento' => 'Complemento',
                'login' => 'Login'
            ];
            ?>
            <?php foreach ($usuario as $campo => $valor): ?>
                <div class="campo">
                    <strong><?= $nomes_amigaveis[$campo] ?? ucfirst($campo) ?>:</strong> <?= htmlspecialchars($valor) ?>
                </div>
            <?php endforeach; ?>
            <div class="mt-3">
                <button type="button" class="btn-atualizar" id="abrirModal">Atualizar</button>
                <button type="button" class="btn btn-secondary" id="abrirModalLogin">Alterar Login</button>
                <button type="button" class="btn btn-secondary" id="abrirModalSenha">Alterar Senha</button>

            </div>
        <?php elseif ($aba == 'favoritos'): ?>
            <h2>Favoritos</h2>
            <p>Você ainda não adicionou nenhum item aos favoritos.</p>
        <?php elseif ($aba == 'carrinho'): ?>
            <h2>Carrinho</h2>
            <p>Seu carrinho está vazio no momento.</p>
        <?php elseif ($aba == 'compras'): ?>
            <h2>Histórico de Compras</h2>
            <p>Você ainda não realizou nenhuma compra.</p>
        <?php else: ?>
            <p>Aba inválida.</p>
        <?php endif; ?>
    </main>

    <!-- Modal de Atualização -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-content">
            <span class="close-button" id="closeModal">&times;</span>
            <h2>Atualizar Dados</h2>
            <form method="post">
                <input type="hidden" name="salvar_dados" value="1" />
                <label>Telefone Celular:</label>
                <input type="text" name="telefonec" id="telefonec" value="<?= htmlspecialchars($usuario['telefonec']) ?>" />
                <label>Telefone Fixo:</label>
                <input type="text" name="telefonef" id="telefonef" value="<?= htmlspecialchars($usuario['telefonef']) ?>" />
                <label>CEP:</label>
                <input type="text" name="cep" id="cep" value="<?= htmlspecialchars($usuario['cep']) ?>" />
                <label>Rua:</label>
                <input type="text" name="rua" id="rua" value="<?= htmlspecialchars($usuario['rua']) ?>" readonly />
                <label>Bairro:</label>
                <input type="text" name="bairro" id="bairro" value="<?= htmlspecialchars($usuario['bairro']) ?>" readonly />
                <label>Cidade:</label>
                <input type="text" name="cidade" id="cidade" value="<?= htmlspecialchars($usuario['cidade']) ?>" readonly />
                <label>UF:</label>
                <input type="text" name="uf" id="uf" value="<?= htmlspecialchars($usuario['uf']) ?>" readonly />
                <label>Número:</label>
                <input type="text" name="numero" value="<?= htmlspecialchars($usuario['numero']) ?>" />
                <label>Complemento:</label>
                <input type="text" name="complemento" value="<?= htmlspecialchars($usuario['complemento']) ?>" />
                <button type="submit" class="btn-salvar">Salvar</button>
            </form>
        </div>
    </div>

    <!-- Modal Login -->
    <div class="modal-overlay" id="modalLogin">
        <div class="modal-content">
            <span class="close-button" id="fecharModalLogin">&times;</span>
            <h2>Alterar Login</h2>
            <form method="post">
                <input type="hidden" name="alterar_login" value="1">
                <div class="mb-3"><label>Login Atual:</label><input name="login_antigo" class="form-control"></div>
                <div class="mb-3"><label>Novo Login:</label><input name="login_novo" class="form-control"></div>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </form>
        </div>
    </div>



    <!-- Modal Senha -->
    <div class="modal-overlay" id="modalSenha">
        <div class="modal-content">
            <span class="close-button" id="fecharModalSenha">&times;</span>
            <h2>Alterar Senha</h2>
            <form method="post">
                <input type="hidden" name="alterar_senha" value="1">
                <div class="mb-3"><label>Senha Atual:</label><input type="password" name="senha_antiga" class="form-control"></div>
                <div class="mb-3"><label>Nova Senha:</label><input type="password" name="senha_nova" class="form-control"></div>
                <div class="mb-3"><label>Confirmar Nova Senha:</label><input type="password" name="senha_confirma" class="form-control"></div>
                <button type="submit" class="btn btn-primary">Salvar</button>
            </form>
        </div>
    </div>



    <!-- Scripts -->
    <script src="https://unpkg.com/imask"></script>
    <script>
        IMask(document.getElementById('cep'), {
            mask: '00000-000'
        });
        IMask(document.getElementById('telefonec'), {
            mask: '(+00)(00)00000-0000'
        });
        IMask(document.getElementById('telefonef'), {
            mask: '(+00)(00)0000-0000'
        });

        function limpaCamposEndereco() {
            document.getElementById('rua').value = '';
            document.getElementById('bairro').value = '';
            document.getElementById('cidade').value = '';
            document.getElementById('uf').value = '';
        }

        document.getElementById('cep').addEventListener('blur', function() {
            const cep = this.value.replace(/\D/g, '');
            if (cep && /^[0-9]{8}$/.test(cep)) {
                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(res => res.json())
                    .then(data => {
                        if (!data.erro) {
                            document.getElementById('rua').value = data.logradouro;
                            document.getElementById('bairro').value = data.bairro;
                            document.getElementById('cidade').value = data.localidade;
                            document.getElementById('uf').value = data.uf;
                        } else {
                            limpaCamposEndereco();
                            alert('CEP não encontrado.');
                        }
                    })
                    .catch(() => {
                        limpaCamposEndereco();
                        alert('Erro ao buscar CEP.');
                    });
            } else {
                limpaCamposEndereco();
                alert('Formato de CEP inválido.');
            }
        });

        const modal = document.getElementById('modalOverlay');
        const abrirModal = document.getElementById('abrirModal');
        const fecharModal = document.getElementById('closeModal');

        abrirModal.addEventListener('click', () => modal.style.display = 'flex');
        fecharModal.addEventListener('click', () => modal.style.display = 'none');
        window.addEventListener('click', (e) => {
            if (e.target === modal) modal.style.display = 'none';
        });

        // Modal Login
        const modalLogin = document.getElementById('modalLogin');
        const abrirModalLogin = document.getElementById('abrirModalLogin');
        const fecharModalLogin = document.getElementById('fecharModalLogin');

        abrirModalLogin.addEventListener('click', () => modalLogin.style.display = 'flex');
        fecharModalLogin.addEventListener('click', () => modalLogin.style.display = 'none');
        window.addEventListener('click', (e) => {
            if (e.target === modalLogin) modalLogin.style.display = 'none';
        });

        // Modal Senha
        const modalSenha = document.getElementById('modalSenha');
        const abrirModalSenha = document.getElementById('abrirModalSenha');
        const fecharModalSenha = document.getElementById('fecharModalSenha');

        abrirModalSenha.addEventListener('click', () => modalSenha.style.display = 'flex');
        fecharModalSenha.addEventListener('click', () => modalSenha.style.display = 'none');
        window.addEventListener('click', (e) => {
            if (e.target === modalSenha) modalSenha.style.display = 'none';
        });
    </script>
</body>

</html>