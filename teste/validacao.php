<?php

// Inicializa um array para armazenar os erros de validação
$erros = [];
$dados = [];

// Função para validar um campo obrigatório
function validarCampoObrigatorio($valor, $nomeCampo) {
    if (empty(trim($valor))) {
        return "$nomeCampo é obrigatório.";
    }
    return null;
}

// Função para validar o formato do nome completo (permite letras, espaços e acentos)
function validarNomeCompleto($nome) {
    if (!preg_match('/^[a-zA-ZÀ-ú\s]+$/u', trim($nome))) {
        return "Nome completo inválido. Use apenas letras e espaços.";
    }
    return null;
}

// Função para validar o formato da data de nascimento (AAAA-MM-DD)
function validarDataNascimento($data) {
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
        return "Data de nascimento inválida. Formato esperado: AAAA-MM-DD.";
    }
    $partes = explode('-', $data);
    if (!checkdate($partes[1], $partes[2], $partes[0])) {
        return "Data de nascimento inválida.";
    }
    return null;
}

// Função para validar o formato do CPF (XXX.XXX.XXX-XX)
function validarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/is', '', $cpf);
    if (strlen($cpf) != 11) {
        return "CPF inválido.";
    }
    // Algoritmo básico de validação de CPF (simplificado)
    for ($i = 0; $i < 10; $i++) {
        if (str_repeat($i, 11) == $cpf) {
            return "CPF inválido.";
        }
    }
    $dvs = substr($cpf, 9, 2);
    $dv1 = 0;
    for ($i = 0, $j = 10; $i < 9; $i++, $j--) {
        $dv1 += intval($cpf[$i]) * $j;
    }
    $dv1 = (11 - ($dv1 % 11)) > 9 ? 0 : (11 - ($dv1 % 11));
    $dv2 = 0;
    for ($i = 0, $j = 11; $i < 10; $i++, $j--) {
        $dv2 += intval($cpf[$i]) * $j;
    }
    $dv2 = (11 - ($dv2 % 11)) > 9 ? 0 : (11 - ($dv2 % 11));
    if ($dvs != (($dv1 < 10 ? '0' : '') . $dv1 . ($dv2 < 10 ? '0' : '') . $dv2)) {
        return "CPF inválido.";
    }
    return null;
}

// Função para validar o formato do telefone celular ((XX) XXXXX-XXXX)
function validarCelular($celular) {
    if (!preg_match('/^\(\d{2}\) \d{5}-\d{4}$/', $celular)) {
        return "Telefone celular inválido. Formato esperado: (XX) XXXXX-XXXX.";
    }
    return null;
}

// Função para validar o formato do telefone fixo ((XX) XXXX-XXXX)
function validarFixo($fixo) {
    if (!preg_match('/^\(\d{2}\) \d{4}-\d{4}$/', $fixo)) {
        return "Telefone fixo inválido. Formato esperado: (XX) XXXX-XXXX.";
    }
    return null;
}

// Função para validar o formato do CEP (XXXXX-XXX) e consultar o ViaCEP
function validarCEP($cep) {
    if (!preg_match('/^\d{5}-\d{3}$/', $cep)) {
        return "CEP inválido. Formato esperado: XXXXX-XXX.";
    }

    // Consultar a API do ViaCEP
    $url = "https://viacep.com.br/ws/" . preg_replace('/[^0-9]/', '', $cep) . "/json/";
    $resultado = json_decode(file_get_contents($url));

    if (isset($resultado->erro)) {
        return "CEP não encontrado.";
    }

    // Se o CEP for válido e encontrado, armazenar os dados
    $GLOBALS['dados']['campo_logradouro'] = $resultado->logradouro;
    $GLOBALS['dados']['campo_complemento'] = $resultado->complemento;
    $GLOBALS['dados']['campo_bairro'] = $resultado->bairro;
    $GLOBALS['dados']['campo_cidade'] = $resultado->localidade;
    $GLOBALS['dados']['campo_uf'] = $resultado->uf;

    return null;
}

// Função para validar campos de endereço (permite letras, números, espaços, traços e pontos)
function validarEndereco($endereco, $nomeCampo) {
    if (!preg_match('/^[a-zA-Z0-9À-ú\s\-\.]+$/u', trim($endereco))) {
        return "$nomeCampo inválido.";
    }
    return null;
}

// Função para validar o login (permite letras minúsculas e números)
function validarLogin($login) {
    if (!preg_match('/^[a-z0-9]+$/', trim($login))) {
        return "Login inválido. Use apenas letras minúsculas e números.";
    }
    return null;
}

// Função para validar a senha (mínimo 6 caracteres)
function validarSenha($senha) {
    if (strlen(trim($senha)) < 6) {
        return "A senha deve ter no mínimo 6 caracteres.";
    }
    return null;
}

// Função para validar a confirmação da senha
function validarConfirmacaoSenha($senha, $confirmacao) {
    if ($senha !== $confirmacao) {
        return "As senhas não coincidem.";
    }
    return null;
}

// Processamento dos dados do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação dos campos obrigatórios
    $erros['campo_nome'] = validarCampoObrigatorio($_POST['campo_nome'], 'Nome Completo');
    $erros['campo_data'] = validarCampoObrigatorio($_POST['campo-data'], 'Data de Nascimento');
    $erros['campo_sexo'] = validarCampoObrigatorio($_POST['campo_sexo'], 'Sexo');
    $erros['campo_materno'] = validarCampoObrigatorio($_POST['campo_materno'], 'Nome Materno');
    $erros['campo_cpf'] = validarCampoObrigatorio($_POST['campo_cpf'], 'CPF');
    $erros['campo_celular'] = validarCampoObrigatorio($_POST['campo_celular'], 'Telefone Celular');
    $erros['campo_cep'] = validarCampoObrigatorio($_POST['campo_cep'], 'CEP');
    $erros['campo_logradouro'] = validarCampoObrigatorio($_POST['campo_logradouro'], 'Logradouro');
    $erros['campo_no'] = validarCampoObrigatorio($_POST['campo_no'], 'Número');
    $erros['campo_bairro'] = validarCampoObrigatorio($_POST['campo_bairro'], 'Bairro');
    $erros['campo_cidade'] = validarCampoObrigatorio($_POST['campo_cidade'], 'Cidade');
    $erros['campo_uf'] = validarCampoObrigatorio($_POST['campo_uf'], 'UF');
    $erros['campo_login'] = validarCampoObrigatorio($_POST['campo_login'], 'Login');
    $erros['campo_senha'] = validarCampoObrigatorio($_POST['campo_senha'], 'Senha');
    $erros['campo_confirma'] = validarCampoObrigatorio($_POST['campo_confirma'], 'Confirmar Senha');

    // Validação dos formatos
    if (empty($erros['campo_nome'])) {
        $erros['campo_nome'] = validarNomeCompleto($_POST['campo_nome']);
        $dados['campo_nome'] = htmlspecialchars($_POST['campo_nome']);
    }
    if (empty($erros['campo_data'])) {
        $erros['campo_data'] = validarDataNascimento($_POST['campo-data']);
        $dados['campo_data'] = htmlspecialchars($_POST['campo-data']);
    }
    $dados['campo_sexo'] = htmlspecialchars($_POST['campo_sexo']);
    if (empty($erros['campo_materno'])) {
        $erros['campo_materno'] = validarNomeCompleto($_POST['campo_materno']);
        $dados['campo_materno'] = htmlspecialchars($_POST['campo_materno']);
    }
    if (empty($erros['campo_cpf'])) {
        $erros['campo_cpf'] = validarCPF($_POST['campo_cpf']);
        $dados['campo_cpf'] = htmlspecialchars($_POST['campo_cpf']);
    }
    if (empty($erros['campo_celular'])) {
        // Remove caracteres não numéricos para validar o formato
        $celularFormatado = preg_replace('/[^0-9]/', '', $_POST['campo_celular']);
        if (strlen($celularFormatado) == 11) {
            $dados['campo_celular'] = htmlspecialchars(preg_replace('/^(\d{2})(\d{5})(\d{4})$/', '($1) $2-$3', $celularFormatado));
            $erros['campo_celular'] = validarCelular($dados['campo_celular']);
        } else {
            $erros['campo_celular'] = "Telefone celular inválido. Formato esperado: (XX) XXXXX-XXXX.";
        }
    } else {
        $dados['campo_celular'] = htmlspecialchars($_POST['campo_celular']);
    }
    if (!empty($_POST['campo_fixo'])) {
        $fixoFormatado = preg_replace('/[^0-9]/', '', $_POST['campo_fixo']);
        if (strlen($fixoFormatado) == 10) {
            $dados['campo_fixo'] = htmlspecialchars(preg_replace('/^(\d{2})(\d{4})(\d{4})$/', '($1) $2-$3', $fixoFormatado));
            $erros['campo_fixo'] = validarFixo($dados['campo_fixo']);
        } else {
            $erros['campo_fixo'] = "Telefone fixo inválido. Formato esperado: (XX) XXXX-XXXX.";
        }
    } else {
        $dados['campo_fixo'] = htmlspecialchars($_POST['campo_fixo']);
    }
    if (empty($erros['campo_cep'])) {
        $erros['campo_cep'] = validarCEP($_POST['campo_cep']);
        $dados['campo_cep'] = htmlspecialchars($_POST['campo_cep']);
        // Se o CEP for válido, os dados de endereço já estarão em $dados
    } else {
        $dados['campo_cep'] = htmlspecialchars($_POST['campo_cep']);
        $dados['campo_logradouro'] = htmlspecialchars($_POST['campo_logradouro']);
        $dados['campo_complemento'] = htmlspecialchars($_POST['campo_complemento']);
        $dados['campo_bairro'] = htmlspecialchars($_POST['campo_bairro']);
        $dados['campo_cidade'] = htmlspecialchars($_POST['campo_cidade']);
        $dados['campo_uf'] = htmlspecialchars($_POST['campo_uf']);
    }
    if (empty($erros['campo_logradouro'])) {
        $erros['campo_logradouro'] = validarEndereco($_POST['campo_logradouro'], 'Logradouro');
        if (isset($GLOBALS['dados']['campo_logradouro'])) {
            $dados['campo_logradouro'] = htmlspecialchars($GLOBALS['dados']['campo_logradouro']);
        } else {
            $dados['campo_logradouro'] = htmlspecialchars($_POST['campo_logradouro']);
        }
    }
    if (empty($erros['campo_no'])) {
        $dados['campo_no'] = htmlspecialchars($_POST['campo_no']);
    }
    if (!empty($_POST['campo_complemento'])) {
        $dados['campo_complemento'] = htmlspecialchars($_POST['campo_complemento']);
    }
    if (empty($erros['campo_bairro'])) {
        if (isset($GLOBALS['dados']['campo_bairro'])) {
            $dados['campo_bairro'] = htmlspecialchars($GLOBALS['dados']['campo_bairro']);
        } else {
            $dados['campo_bairro'] = validarEndereco($_POST['campo_bairro'], 'Bairro');
            $dados['campo_bairro'] = htmlspecialchars($_POST['campo_bairro']);
        }
    }
    if (empty($erros['campo_cidade'])) {
        if (isset($GLOBALS['dados']['campo_cidade'])) {
            $dados['campo_cidade'] = htmlspecialchars($GLOBALS['dados']['campo_cidade']);
        } else {
            $dados['campo_cidade'] = validarEndereco($_POST['campo_cidade'], 'Cidade');
            $dados['campo_cidade'] = htmlspecialchars($_POST['campo_cidade']);
        }
    }
    if (empty($erros['campo_uf'])) {
        if (isset($GLOBALS['dados']['campo_uf'])) {
            $dados['campo_uf'] = htmlspecialchars($GLOBALS['dados']['campo_uf']);
        } else {
            $erros['campo_uf'] = validarEndereco($_POST['campo_uf'], 'UF');
            $dados['campo_uf'] = htmlspecialchars($_POST['campo_uf']);
        }
    }
    if (empty($erros['campo_login'])) {
        $erros['campo_login'] = validarLogin($_POST['campo_login']);
        $dados['campo_login'] = htmlspecialchars($_POST['campo_login']);
    }
    if (empty($erros['campo_senha'])) {
        $erros['campo_senha'] = validarSenha($_POST['campo_senha']);
        $dados['campo_senha'] = $_POST['campo_senha']; // Não precisa escapar para validação
    }
    if (empty($erros['campo_confirma'])) {
        $erros['campo_confirma'] = validarConfirmacaoSenha($_POST['campo_senha'], $_POST['campo_confirma']);
        $dados['campo_confirma'] = $_POST['campo_confirma']; // Não precisa escapar para validação
    }

    // Verifica se há algum erro
    if (array_filter($erros)) {
        // Se houver erros, redireciona de volta para o formulário com os erros e dados
        session_start();
        $_SESSION['erros'] = $erros;
        $_SESSION['dados'] = $dados;
        header("Location: cadastro.php");
        exit();
    } else {
        // Se não houver erros, os dados estão validados
        // Aqui você pode processar os dados para salvar no banco de dados, etc.
        echo "<h2>Cadastro realizado com sucesso!</h2>";
        echo "<pre>";
        print_r($dados);
        echo "</pre>";
        // Limpar as sessões de erro e dados, se necessário
        // unset($_SESSION['erros']);
        // unset($_SESSION['dados']);
    }
} else {
    // Se o acesso não for por POST, redireciona para o formulário
    header("Location: cadastro.php");
    exit();
}

?>