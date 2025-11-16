<?php
// validacao.php

$nomeUsuario = '';
$nomeMaterno = '';
$mensagemNome = '';
$mensagemMae = '';
$classeNome = '';
$classeMae = '';



$sexo = $_POST['sexo'] ?? '';
$classeSexo = '';
$mensagemSexo = '';




$cpf = '';
$mensagemCPF = '';
$classeCPF = '';




$email = '';
$mensagemEmail = '';
$classeEmail = '';




$celular = '';
$mensagemCelular = '';
$classeCelular = '';

$classeTelefone = '';
$telefone = $_POST['telefone'] ?? '';


$classeCep = '';
$cep = $_POST['cep'] ?? '';


$classeUf = '';
$uf = $_POST['uf'] ?? '';


$classeLogin = '';
$login = $_POST['login'] ?? '';

$classeSenha = '';




$classeSenhac = '';
$mensagemSenhac = '';



$cep = $_POST['cep'] ?? '';
$classeCep = '';
$mensagemCep = '';




$rua = $_POST['rua'] ?? '';
$classeRua = '';
$mensagemRua = '';

$bairro = $_POST['bairro'] ?? '';
$classeBairro = '';
$mensagemBairro = '';

$cidade = $_POST['cidade'] ?? '';
$classeCidade = '';
$mensagemCidade = '';








$mensagemNome = "";
$mensagemMae = "";
$mensagemSexo = "";
$mensagemCPF = "";
$mensagemEmail = "";
$mensagemCelular = "";
$mensagemTelefone = "";
$mensagemCep = "";
$mensagemRua = "";
$mensagemBairro = "";
$mensagemCidade = "";
$mensagemUf = "";
$mensagemLogin = "";
$mensagemSenha = "";
$mensagemSenhac = "";








function alfabetico($texto): bool
{
    return preg_match('/^[a-zA-ZÀ-ÿ\s]+$/', $texto);
}

function texto($texto, int $min = 15, int $max = 80): bool
{
    $comprimento = strlen(trim($texto));
    return ($comprimento >= $min && $comprimento <= $max && alfabetico($texto));
}

function validarCPF($cpf): bool
{
    // Remove caracteres não numéricos
    $cpf = preg_replace('/[^0-9]/', '', $cpf);

    // CPF precisa ter 11 dígitos
    if (strlen($cpf) != 11 || preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    // Calcula o primeiro dígito verificador
    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($c = 0; $c < $t; $c++) {
            $soma += $cpf[$c] * (($t + 1) - $c);
        }
        $digito = ((10 * $soma) % 11) % 10;
        if ($cpf[$c] != $digito) {
            return false;
        }
    }

    return true;
}








function consultarCep($cep)
{
    // Remove caracteres não numéricos do CEP
    $cep = preg_replace('/\D/', '', $cep);

    // Verifica se o CEP tem o formato correto (8 dígitos)
    if (strlen($cep) != 8) {
        return false; // CEP inválido
    }

    // URL da API ViaCEP
    $url = "https://viacep.com.br/ws/$cep/json/";

    // Fazendo a requisição para a API
    $response = file_get_contents($url);

    // Verifica se houve erro na requisição
    if ($response === false) {
        return false;
    }

    // Converte a resposta JSON para um array associativo
    $data = json_decode($response, true);

    // Verifica se o CEP é válido
    if (isset($data['erro']) && $data['erro'] == true) {
        return false;
    }

    return $data; // Retorna os dados do endereço
}



function verificarCep($cep)
{
    $cep = preg_replace('/[^0-9]/', '', $cep);

    if (strlen($cep) !== 8) {
        return false;
    }

    $url = "https://viacep.com.br/ws/{$cep}/json/";
    $response = @file_get_contents($url); // Adiciona @ para evitar warning feio

    if ($response === FALSE) {
        return false;
    }

    $dados = json_decode($response, true);

    if (isset($dados['erro'])) {
        return false;
    }

    return $dados;
}






if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nomeUsuario = $_POST['nomec'] ?? '';
    $valido = texto($nomeUsuario, 3, 80);
    if ($valido) {
        $mensagemNome = 'O nome completo é válido';
        $classeNome = 'is-valid';
    } else {
        $mensagemNome = 'O nome completo precisa ter entre 3 a 80 caracteres e conter letras';
        $classeNome = 'is-invalid';
    }


    $nomeMaterno = $_POST['nomem'] ?? '';
    $valido = texto($nomeMaterno, 15, 80);
    if ($valido) {
        $mensagemMae = 'O nome materno é válido';
        $classeMae = 'is-valid';
    } else {
        $mensagemMae = 'O nome materno precisa ter entre 3 a 80 caracteres e conter letras';
        $classeMae = 'is-invalid';
    }

    // Validação de sexo
    $valoresPermitidos = ['M', 'F', 'N'];
    if (in_array($sexo, $valoresPermitidos)) {
        $mensagemSexo = 'Sexo selecionado com sucesso!';
        $classeSexo = 'is-valid';
    } else {
        $mensagemSexo = 'Por favor, selecione uma opção de sexo.';
        $classeSexo = 'is-invalid';
    }



    $dataNascimento = $_POST['data-nascimento'] ?? '';

    if (empty($dataNascimento)) {
        $erros['data-nascimento'] = "Informe a data de nascimento.";
    } else {
        $dataObj = DateTime::createFromFormat('Y-m-d', $dataNascimento);

        if (!$dataObj || $dataObj->format('Y-m-d') !== $dataNascimento) {
            $erros['data-nascimento'] = "Data de nascimento inválida.";
        } else {
            $hoje = new DateTime();
            $idade = $hoje->diff($dataObj)->y;

            if ($idade < 18) {
                $erros['data-nascimento'] = "Você precisa ter pelo menos 18 anos.";
            }
        }
    }

    $cpf = $_POST['cpf'] ?? '';
    if (validarCPF($cpf)) {
        $mensagemCPF = 'CPF válido!';
        $classeCPF = 'is-valid';
    } else {
        $mensagemCPF = 'CPF inválido. Verifique se digitou corretamente.';
        $classeCPF = 'is-invalid';
    }

    $email = $_POST['email'] ?? '';

    if (!empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagemEmail = 'E-mail válido!';
        $classeEmail = 'is-valid';
    } else {
        $mensagemEmail = 'E-mail inválido. Digite um e-mail válido, tipo: fulano@dominio.com';
        $classeEmail = 'is-invalid';
    }

    $celular = $_POST['celular'] ?? '';

    // Regex: começa com +55, dois dígitos de DDD, traço, e 8 ou 9 dígitos de número
    $padraoCelular = '/^\(\d{2}\)\d{5}-\d{4}$/';


    if (!empty($celular) && preg_match($padraoCelular, $celular)) {
        $mensagemCelular = 'Número de celular válido!';
        $classeCelular = 'is-valid';
    } else {
        $mensagemCelular = 'Número inválido. Use o formato (XX)XXXXXXXX ou (XX)XXXXXXXXX';
        $classeCelular = 'is-invalid';
    }

    $telefone = $_POST['telefone'] ?? '';

    // Padrão: dois dígitos do DDD, espaço, e exatamente 8 dígitos depois
    $padraoTelefone = '/^\(\d{2}\)\d{4}-\d{4}$/';

    if (!empty($telefone) && preg_match($padraoTelefone, $telefone)) {
        $mensagemTelefone = 'Telefone fixo válido!';
        $classeTelefone = 'is-valid';
    } else {
        $mensagemTelefone = 'Telefone inválido. Use o formato (XX)XXXXXXXX';
        $classeTelefone = 'is-invalid';
    }


    $dadosCep = verificarCep($cep);
    $validoc = $dadosCep !== false;
    if ($validoc) {
        $mensagemCep = 'O CEP é válido';
        $classeCep = 'is-valid';
    } else {
        $mensagemCep = 'CEP inválido';
        $classeCep = 'is-invalid';
    }


    if (strlen(trim($rua)) >= 3) {
        $classeRua = 'is-valid';
        $mensagemRua = 'Rua preenchida corretamente.';
    } else {
        $classeRua = 'is-invalid';
        $mensagemRua = 'Preencha o nome da rua.';
    }





    if (strlen(trim($bairro)) >= 3) {
        $classeBairro = 'is-valid';
        $mensagemBairro = 'Bairro preenchido corretamente.';
    } else {
        $classeBairro = 'is-invalid';
        $mensagemBairro = 'Preencha o nome do Bairro.';
    }



    if (strlen(trim($cidade)) >= 3) {
        $classeCidade = 'is-valid';
        $mensagemCidade = 'Cidade preenchida corretamente.';
    } else {
        $classeCidade = 'is-invalid';
        $mensagemCidade = 'Preencha o nome da Cidade    .';
    }











    $uf = strtoupper($_POST['uf'] ?? ''); // já converte pra maiúsculo direto

    $ufsValidas = [
        'AC',
        'AL',
        'AP',
        'AM',
        'BA',
        'CE',
        'DF',
        'ES',
        'GO',
        'MA',
        'MT',
        'MS',
        'MG',
        'PA',
        'PB',
        'PR',
        'PE',
        'PI',
        'RJ',
        'RN',
        'RS',
        'RO',
        'RR',
        'SC',
        'SP',
        'SE',
        'TO'
    ];

    if (!empty($uf) && in_array($uf, $ufsValidas)) {
        $mensagemUf = 'UF válida!';
        $classeUf = 'is-valid';
    } else {
        $mensagemUf = 'UF inválida. Use a sigla do estado (ex: SP, RJ, MG...)';
        $classeUf = 'is-invalid';
    }

    $login = $_POST['login'] ?? '';

    if (!empty($login) && preg_match('/^[a-zA-Z]{6}$/', $login)) {
        $mensagemLogin = 'Login válido!';
        $classeLogin = 'is-valid';
    } else {
        $mensagemLogin = 'Login deve conter exatamente 6 letras (A-Z ou a-z)';
        $classeLogin = 'is-invalid';
    }


    $senha = $_POST['senha'] ?? '';

    if (!empty($senha) && preg_match('/^[a-zA-Z]{8}$/', $senha)) {
        $senhaCriptografada = password_hash($senha, PASSWORD_DEFAULT);
        $mensagemSenha = 'Senha válida!';
        $classeSenha = 'is-valid';
    } else {
        $mensagemSenha = 'A senha deve conter exatamente 8 letras (A-Z ou a-z)';
        $classeSenha = 'is-invalid';
    }

    $classeSenhac = '';
    $mensagemSenhac = '';

    $senha = $_POST['senha'] ?? '';
    $senhac = $_POST['senhac'] ?? '';

    if (empty($senha) || empty($senhac)) {
        $mensagemSenhac = 'Preencha os dois campos de senha.';
        $classeSenhac = 'is-invalid';
    } elseif ($senha !== $senhac) {
        $mensagemSenhac = 'As senhas não coincidem.';
        $classeSenhac = 'is-invalid';
    } else {
        $mensagemSenhac = 'Senhas confirmadas com sucesso!';
        $classeSenhac = 'is-valid';
    }


    if (
        $mensagemNome == 'O nome completo é válido' &&
        $mensagemMae == 'O nome materno é válido' &&
        $mensagemSexo == 'Sexo selecionado com sucesso!' &&
        $mensagemCPF == 'CPF válido!' &&
        $mensagemEmail == 'E-mail válido!' &&
        $mensagemCelular == 'Número de celular válido!' &&
        $mensagemTelefone == 'Telefone fixo válido!' &&
        $mensagemCep == 'O CEP é válido' &&
        $mensagemRua == 'Rua preenchida corretamente.' &&
        $mensagemBairro == 'Bairro preenchido corretamente.' &&
        $mensagemCidade == 'Cidade preenchida corretamente.' &&
        $mensagemUf == 'UF válida!' &&
        $mensagemLogin == 'Login válido!' &&
        $mensagemSenha == 'Senha válida!' &&
        $mensagemSenhac == 'Senhas confirmadas com sucesso!'
    ) {

        header("Location: ../html/login.php");
        exit();
    } else {;
    }
}


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>techbox</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js
    ">






    <!--css-->
    <link rel="stylesheet" href="../CSS/registrar.css">



</head>

<body>
    <?php include '../html/headerTop.php';  ?>
    <main>

        <section style="margin-top: 9;">
            <form action="" method="POST" novalidateclass="registrar">
                <div class="container">
                    <div class="row row-cols-1 row-cols-md-2 g-4">


                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control <?= $classeNome ?>"
                                name="nomec"
                                id="nomec"
                                placeholder="Digite seu nome completo"
                                value="<?= htmlspecialchars($nomeUsuario) ?>">
                            <label for="nomec">Nome completo</label>

                            <?php if ($classeNome == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemNome ?></div>
                            <?php elseif ($classeNome == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemNome ?></div>
                            <?php endif; ?>
                        </div>


                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control <?= $classeMae ?>"
                                name="nomem"
                                id="nomem"
                                placeholder="Digite o nome da mãe"
                                value="<?= htmlspecialchars($nomeMaterno) ?>">
                            <label for="nomem">Nome da mãe</label>

                            <?php if ($classeMae == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemMae ?></div>
                            <?php elseif ($classeMae == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemMae ?></div>
                            <?php endif; ?>
                        </div>


                        <div class="col mb-3">
                            <p class="mb-1">Selecione seu Sexo</p>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input <?= $classeSexo ?>" type="radio" name="sexo" id="sexoM" value="M" <?= ($sexo == 'M') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="sexoM">Masculino</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input <?= $classeSexo ?>" type="radio" name="sexo" id="sexoF" value="F" <?= ($sexo == 'F') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="sexoF">Feminino</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input <?= $classeSexo ?>" type="radio" name="sexo" id="sexoN" value="N" <?= ($sexo == 'N') ? 'checked' : '' ?>>
                                <label class="form-check-label" for="sexoN">Não identificar</label>
                            </div>

                            <?php if ($classeSexo == 'is-valid'): ?>
                                <div class="valid-feedback d-block"><?= $mensagemSexo ?></div>
                            <?php elseif ($classeSexo == 'is-invalid'): ?>
                                <div class="invalid-feedback d-block"><?= $mensagemSexo ?></div>
                            <?php endif; ?>
                        </div>


                        <div class="col form-floating mb-3">
                            <input
                                type="date"
                                class="form-control <?php echo isset($erros['data-nascimento']) ? 'is-invalid' : (($_SERVER['REQUEST_METHOD'] === 'POST') ? 'is-valid' : ''); ?>"
                                name="data-nascimento"
                                id="data-nascimento"
                                value="<?php echo $_POST['data-nascimento'] ?? ''; ?>"
                                placeholder="Data de nascimento">
                            <label for="data-nascimento">Data de Nascimento</label>

                            <?php if (isset($erros['data-nascimento'])): ?>
                                <div class="invalid-feedback"><?php echo $erros['data-nascimento']; ?></div>
                            <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
                                <div class="valid-feedback">Data de nascimento válida.</div>
                            <?php endif; ?>
                        </div>




                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control <?= $classeCPF ?>"
                                name="cpf"
                                id="cpf"
                                placeholder="Digite seu CPF"
                                value="<?= htmlspecialchars($cpf) ?>">
                            <label for="cpf">CPF</label>

                            <?php if ($classeCPF == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemCPF ?></div>
                            <?php elseif ($classeCPF == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemCPF ?></div>
                            <?php endif; ?>
                        </div>



                        <div class="col form-floating mb-3">
                            <input
                                type="email"
                                class="form-control <?= $classeEmail ?>"
                                name="email"
                                id="email"
                                placeholder="Digite seu E-mail"
                                value="<?= htmlspecialchars($email) ?>">
                            <label for="email">E-mail</label>

                            <?php if ($classeEmail == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemEmail ?></div>
                            <?php elseif ($classeEmail == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemEmail ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col form-floating mb-3">
                            <input
                                type="tel"
                                class="form-control <?= $classeCelular ?>"
                                name="celular"
                                id="celular"
                                placeholder="Digite seu telefone celular"
                                value="<?= htmlspecialchars($celular) ?>">
                            <label for="celular">Telefone Celular</label>

                            <?php if ($classeCelular == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemCelular ?></div>
                            <?php elseif ($classeCelular == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemCelular ?></div>
                            <?php endif; ?>
                        </div>


                        <div class="col form-floating mb-3">
                            <input
                                type="tel"
                                class="form-control <?= $classeTelefone ?>"
                                name="telefone"
                                id="telefone"
                                placeholder="Digite seu telefone fixo"
                                value="<?= htmlspecialchars($telefone) ?>">
                            <label for="telefone">Telefone Fixo</label>

                            <?php if ($classeTelefone == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemTelefone ?></div>
                            <?php elseif ($classeTelefone == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemTelefone ?></div>
                            <?php endif; ?>
                        </div>




                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="cep"
                                id="cep"
                                placeholder="Digite seu CEP">
                            <div class="invalid-feedback">CEP inválido.</div>
                            <div class="valid-feedback">CEP válido!</div>
                            <label for="cep" class="form-label">CEP</label>
                        </div>


                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="rua"
                                id="rua"
                                placeholder="Digite sua Rua"
                                readonly>
                            <div class="invalid-feedback">Rua invalida.</div>
                            <div class="valid-feedback">Rua Valida</div>
                            <label for="rua" class="form-label">Rua</label>
                        </div>


                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="bairro"
                                id="bairro"
                                placeholder="Digite seu Bairro"
                                readonly>
                            <div class="invalid-feedback">Bairro invalido.</div>
                            <div class="valid-feedback">Bairro valido</div>
                            <label for="Bairro" class="form-label">Bairro</label>
                        </div>






                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="cidade"
                                id="cidade"
                                placeholder="Digite sua cidade"
                                readonly>
                            <div class="invalid-feedback">Cidade invalido.</div>
                            <div class="valid-feedback">Cidade valida</div>
                            <label for="Cidade" class="form-label">Cidade</label>
                        </div>



                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="uf"
                                id="uf"
                                size="2"
                                maxlength="2"
                                placeholder="Digite o estado (UF)"
                                readonly>
                            <div class="invalid-feedback">UF invalida</div>
                            <div class="valid-feedback">UF valida</div>
                            <label for="uf" class="form-label">Uf</label>
                        </div>


                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="numero"
                                id="numero"
                                size="4"
                                maxlength="4"
                                placeholder="Digite o numero da sua casa"
                                >
                            <div class="invalid-feedback">numero invalido</div>
                            <div class="valid-feedback">numero valido</div>
                            <label for="numero" class="form-label">numero</label>
                        </div>

                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control"
                                name="complemento"
                                id="complemento"
                                placeholder="complento"
                                >
                            <div class="invalid-feedback">complemento invalido</div>
                            <div class="valid-feedback">complemento valido</div>
                            <label for="complemento" class="form-label">complemento</label>
                        </div>


                        <div class="col form-floating mb-3">
                            <input
                                type="text"
                                class="form-control <?= $classeLogin ?>"
                                name="login"
                                id="login"
                                placeholder="Digite seu login"
                                maxlength="6"
                                value="<?= htmlspecialchars($login) ?>">
                            <label for="login">Login</label>

                            <?php if ($classeLogin == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemLogin ?></div>
                            <?php elseif ($classeLogin == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemLogin ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col form-floating mb-3">
                            <input
                                type="password"
                                class="form-control <?= $classeSenha ?>"
                                name="senha"
                                id="senha"
                                placeholder="Digite sua senha"
                                maxlength="8">
                            <label for="senha">Senha</label>

                            <?php if ($classeSenha == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemSenha ?></div>
                            <?php elseif ($classeSenha == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemSenha ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="col form-floating mb-3">
                            <input
                                type="password"
                                class="form-control <?= $classeSenhac ?>"
                                name="senhac"
                                id="senhac"
                                placeholder="Confirme sua senha"
                                maxlength="8">
                            <label for="senhac">Confirme Sua Senha</label>

                            <?php if ($classeSenhac == 'is-valid'): ?>
                                <div class="valid-feedback"><?= $mensagemSenhac ?></div>
                            <?php elseif ($classeSenhac == 'is-invalid'): ?>
                                <div class="invalid-feedback"><?= $mensagemSenhac ?></div>
                            <?php endif; ?>
                        </div>


                        <button type="submit" class="btn btn-primary" style="margin-bottom: 1rem;">Enviar</button>

                        <button type="reset" class="btn btn-secondary" style="margin-bottom: 1rem;">Limpar</button>


                    </div>


                </div>

            </form>

        </section>


    </main>
    <footer></footer>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cepInput = document.getElementById('cep');

            cepInput.addEventListener('blur', function() {
                const cep = cepInput.value.replace(/\D/g, '');

                if (cep.length !== 8) {
                    marcarCampoInvalido(cepInput);
                    limparCamposEndereco();
                    return;
                }

                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.erro) {
                            marcarCampoInvalido(cepInput);
                            limparCamposEndereco();
                        } else {
                            marcarCampoValido(cepInput);
                            preencherCampo('rua', data.logradouro);
                            preencherCampo('bairro', data.bairro);
                            preencherCampo('cidade', data.localidade);
                            preencherCampo('uf', data.uf);
                        }
                    })
                    .catch(() => {
                        marcarCampoInvalido(cepInput);
                        limparCamposEndereco();
                    });
            });

            function marcarCampoValido(input) {
                input.classList.remove('is-invalid');
                input.classList.add('is-valid');
            }

            function marcarCampoInvalido(input) {
                input.classList.remove('is-valid');
                input.classList.add('is-invalid');
            }

            function preencherCampo(id, valor) {
                const input = document.getElementById(id);
                input.value = valor;
                marcarCampoValido(input);
            }

            function limparCamposEndereco() {
                ['rua', 'bairro', 'cidade', 'uf'].forEach(id => {
                    const input = document.getElementById(id);
                    input.value = '';
                    marcarCampoInvalido(input);
                });
            }
        });
    </script>


    <script src="https://unpkg.com/imask"></script>


    <script src="../js/mascara.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js
    "></script>


</body>

</html>