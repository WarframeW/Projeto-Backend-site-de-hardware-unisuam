<?php
session_start();
$erros = $_SESSION['erros'] ?? [];
$dados = $_SESSION['dados'] ?? [];

// Limpar as sessões para não exibir os erros/dados na próxima vez que a página for carregada
unset($_SESSION['erros']);
unset($_SESSION['dados']);

// Inicializa os campos com os valores da sessão (se existirem)
$campo_nome = $dados['campo_nome'] ?? "";
$campo_data = $dados['campo_data'] ?? "";
$campo_materno = $dados['campo_materno'] ?? "";
$campo_sexo = $dados['campo_sexo'] ?? "";
$campo_cpf = $dados['campo_cpf'] ?? "";
$campo_celular = $dados['campo_celular'] ?? "";
$campo_fixo = $dados['campo_fixo'] ?? "";
$campo_cep = $dados['campo_cep'] ?? "";
$campo_logradouro = $dados['campo_logradouro'] ?? "";
$campo_no = $dados['campo_no'] ?? "";
$campo_complemento = $dados['campo_complemento'] ?? "";
$campo_bairro = $dados['campo_bairro'] ?? "";
$campo_cidade = $dados['campo_cidade'] ?? "";
$campo_uf = $dados['campo_uf'] ?? "";
$campo_login = $dados['campo_login'] ?? "";
$campo_senha = ""; // Senha não deve ser pré-preenchida por segurança
$campo_confirma = ""; // Confirmação de senha também não


?>

<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>techbox</title>

        <!-- Bootstrap -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">



        <link rel="stylesheet" type="text/css" href="css/cadastro.css">
        <link rel="stylesheet" type="text/css" href="..css/erro.css">
        <title>Livraria Bom Tempo - Cadastro</title>

    </head>

<body>
    <?php include 'headerTop.php';  ?>

    <main>

        <div class="form-container">
            <form id="meuFormulario" method="POST" action="validacaoCadastro.php" novalidate>
                <label for="nome">Nome Completo:</label>
                <input type="text" id="nome" name="campo_nome" value="<?= htmlspecialchars($campo_nome) ?>" placeholder="Digite seu nome completo">
                <?php if (isset($erros['campo_nome'])): ?>
                    <div class="erro-campo"><?= $erros['campo_nome'] ?></div>
                <?php endif; ?>

                <label for="data">Data de Nascimento</label>
                <input type="text" name='campo_data' placeholder="DD/MM/AAAA" id="datanasc" value="<?= htmlspecialchars($campo_data) ?>" />
                <?php if (isset($erros['campo_data'])): ?>
                    <div class="erro-campo"><?= $erros['campo_data'] ?></div>
                <?php endif; ?>

                <label for="sexo">Sexo</label>
                <select id="sexo" name="campo_sexo">
                    <option value="M" <?= ($campo_sexo === 'M') ? 'selected' : '' ?>>Masculino</option>
                    <option value="F" <?= ($campo_sexo === 'F') ? 'selected' : '' ?>>Feminino</option>
                    <option value="O" <?= ($campo_sexo === 'O') ? 'selected' : '' ?>>Outro</option>
                </select>
                <?php if (isset($erros['campo_sexo'])): ?>
                    <div class="erro-campo"><?= $erros['campo_sexo'] ?></div>
                <?php endif; ?>


                <?php if (isset($erros['campo_sexo'])): ?>
                    <div class="erro-campo"><?= $erros['campo_sexo'] ?></div>
                <?php endif; ?>

                <label for="mae">Nome Materno:</label>
                <input type="text" id="nomem" name="campo_materno" value="<?= htmlspecialchars($campo_materno) ?>" placeholder="Digite o nome da mãe">
                <?php if (isset($erros['campo_materno'])): ?>
                    <div class="erro-campo"><?= $erros['campo_materno'] ?></div>
                <?php endif; ?>

                <label for="cpf">CPF</label>
                <input type=TEXT name='campo_cpf' placeholder="xxx.xxx.xxx-xx" id="cpf" value="<?= htmlspecialchars($campo_cpf) ?>" />
                <?php if (isset($erros['campo_cpf'])): ?>
                    <div class="erro-campo"><?= $erros['campo_cpf'] ?></div>
                <?php endif; ?>
                <br>

                <label for="celular">Telefone Celular</label>
                <INPUT type=TEXT name='campo_celular' placeholder="(+xx)(xx) xxxxx-xxxx" id="telefonec" value="<?= htmlspecialchars($campo_celular) ?>" />
                <?php if (isset($erros['campo_celular'])): ?>
                    <div class="erro-campo"><?= $erros['campo_celular'] ?></div>
                <?php endif; ?>

                <label for="fixo">Telefone Fixo</label>
                <INPUT type=text name='campo_fixo' placeholder="(+xx)(xx) xxxx-xxxx" id="telefonef" value="<?= htmlspecialchars($campo_fixo) ?>" />
                <?php if (isset($erros['campo_fixo'])): ?>
                    <div class="erro-campo"><?= $erros['campo_fixo'] ?></div>
                <?php endif; ?>

                <label for="cep">CEP</label>
                <input type=text name='campo_cep' id="cep" value="<?= htmlspecialchars($campo_cep) ?>" placeholder="xxxxx-xxx" />
                <?php if (isset($erros['campo_cep'])): ?>
                    <div class="erro-campo"><?= $erros['campo_cep'] ?></div>
                <?php endif; ?>

                <label for="logradouro">Logradouro</label>
                <input type=text name='campo_logradouro' id="rua" value="<?= htmlspecialchars($campo_logradouro) ?>" readonly />
                <?php if (isset($erros['campo_logradouro'])): ?>
                    <div class="erro-campo"><?= $erros['campo_logradouro'] ?></div>
                <?php endif; ?>

                <label for="numero">Número</label>
                <input type=text name='campo_no' id="numero" value="<?= htmlspecialchars($campo_no) ?>" />
                <?php if (isset($erros['campo_no'])): ?>
                    <div class="erro-campo"><?= $erros['campo_no'] ?></div>
                <?php endif; ?>

                <label for="complemento">Complemento</label>
                <INPUT type=text name='campo_complemento' id="complemento" value="<?= htmlspecialchars($campo_complemento) ?>" />
                <?php if (isset($erros['campo_complemento'])): ?>
                    <div class="erro-campo"><?= $erros['campo_complemento'] ?></div>
                <?php endif; ?>

                <label for="bairro">Bairro</label>
                <input type=text name='campo_bairro' id="bairro" value="<?= htmlspecialchars($campo_bairro) ?>" readonly />
                <?php if (isset($erros['campo_bairro'])): ?>
                    <div class="erro-campo"><?= $erros['campo_bairro'] ?></div>
                <?php endif; ?>

                <label for="cidade">Cidade</label>
                <input type=text name='campo_cidade' id="bairro" value="<?= htmlspecialchars($campo_cidade) ?>" readonly />
                <?php if (isset($erros['campo_cidade'])): ?>
                    <div class="erro-campo"><?= $erros['campo_cidade'] ?></div>
                <?php endif; ?>

                <label for="uf">UF</label>
                <input type=text name='campo_uf' id="uf" value="<?= htmlspecialchars($campo_uf) ?>" readonly />
                <?php if (isset($erros['campo_uf'])): ?>
                    <div class="erro-campo"><?= $erros['campo_uf'] ?></div>
                <?php endif; ?>

                <label for="login">Login</label>
                <input type=text name='campo_login' id='login' autocomplete="off" value="<?= htmlspecialchars($campo_login) ?>" />
                <?php if (isset($erros['campo_login'])): ?>
                    <div class="erro-campo"><?= $erros['campo_login'] ?></div>
                <?php endif; ?>

                <label for="senha">Senha</label>
                <input type=password name='campo_senha' id='senha' autocomplete="off" />
                <?php if (isset($erros['campo_senha'])): ?>
                    <div class="erro-campo"><?= $erros['campo_senha'] ?></div>
                <?php endif; ?>

                <label for="confirma">Confirmar Senha</label>
                <input type=password name='campo_confirma' id='confirma'>
                <?php if (isset($erros['campo_confirma'])): ?>
                    <div class="erro-campo"><?= $erros['campo_confirma'] ?></div>
                <?php endif; ?>

                <div class='button'>
                    <button type="submit">Enviar</button>
                    <button type="reset">Limpar</button>
                </div>
            </form>

    </main>

    <script src="https://unpkg.com/imask"></script>
    <script src="js/mascara.js"></script>
    <script src="js/viacep.js"></script>
</body>

</html>