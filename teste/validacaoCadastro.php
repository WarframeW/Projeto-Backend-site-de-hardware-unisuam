<?php

session_start(); // Garanta que a sessão seja iniciada para acessar $_SESSION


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

// Função para validar o formato da data de nascimento (DD/MM/AAAA)
function validarDataNascimento($data) {
    if (!preg_match('/^\d{2}\/\d{2}\/\d{4}$/', $data)) {
        return "Data de nascimento inválida. Formato esperado: DD/MM/AAAA.";
    }
    /*$partes = explode('-', $data);
    $dia = $partes[0];
    $mes = $partes[1];
    $ano = $partes[2];
    $data= $mes.'-'.$dia.'-'.$ano;
    return null;*/
}

// Função para validar o formato do CPF (XXX.XXX.XXX-XX)
function validarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/is', '', $cpf);
    if (strlen($cpf) != 11) {
        return "CPF inválido.";
    }

    // Verifica se é uma das sequências inválidas especificadas
    if (in_array($cpf, ['11111111111', '22222222222', '33333333333', '44444444444', '55555555555', '66666666666', '77777777777', '88888888888', '99999999999'])) {
        return "CPF inválido.";
    }



    // Algoritmo básico de validação de CPF (simplificado)
        $soma = 0;
    $soma += $cpf[0] * 10;
    $soma += $cpf[1] * 9;
    $soma += $cpf[2] * 8;
    $soma += $cpf[3] * 7;
    $soma += $cpf[4] * 6;
    $soma += $cpf[5] * 5;
    $soma += $cpf[6] * 4;
    $soma += $cpf[7] * 3;
    $soma += $cpf[8] * 2;
    $soma = ($soma * 10) % 11;
    if ($soma == 10 || $soma == 11) {
        $soma = 0;
    }
   
    if ($soma != $cpf[9]) {
        return "CPF inválido.";
    }

    $soma = 0;
    $soma += $cpf[0] * 11;
    $soma += $cpf[1] * 10;
    $soma += $cpf[2] * 9;
    $soma += $cpf[3] * 8;
    $soma += $cpf[4] * 7;
    $soma += $cpf[5] * 6;
    $soma += $cpf[6] * 5;
    $soma += $cpf[7] * 4;
    $soma += $cpf[8] * 3;
    $soma += $cpf[9] * 2;
    $soma = ($soma * 10) % 11;
    if ($soma == 10 || $soma == 11) {
        $soma = 0;
    }
    if ($soma != $cpf[10]) {
          return "CPF inválido.";
    }
    return null;
}

// Função para validar o formato do telefone celular ((+xx)(xx)XXXXX-XXXX)
function validarCelular($celular) {
    if (!preg_match('/\(\+\d{2}\)\(\d{2}\)\d{5}-\d{4}$/', $celular)) {
        return "Telefone celular inválido. Formato esperado: (+xx)(xx) xxxxx-xxxx.";
    }
    return null;
}

// Função para validar o formato do telefone fixo ((xx) xxxx-xxxx)
function validarFixo($fixo) {
    if (!preg_match('/^\(\+\d{2}\)\(\d{2}\)\d{4}-\d{4}$/', $fixo)) {
        return  "Telefone fixo inválido. Formato esperado:(+xx)(xx) xxxx-xxxx.";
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
    if (!preg_match('/^[a-zA-ZÀ-ú\s]+$/', trim($login))) {
        return "Login inválido. Use apenas letras minúsculas e números.";
    }
    return null;
}

// Função para validar a senha (precisa ter 8 caracteres)
function validarSenha($senha) {
    if ( (!preg_match('/^[a-zA-ZÀ-ú\s]+$/u', trim($senha))) or !((strlen(trim($senha))) === 8) ) {
        return "A senha deve ter 8 caracteres alfabéticos.";
    }
    return null;
}

// Função para validar a confirmação da senha
function validarConfirmacaoSenha($senha, $confirmacao) {
    if ( (!preg_match('/^[a-zA-ZÀ-ú\s]+$/u', trim($confirmacao))) or !((strlen(trim($confirmacao))) === 8) ){
        return "A senha deve ter 8 caracteres alfabéticos.";
    }

    if ($senha !== $confirmacao) {
        return "As senhas não coincidem.";
    }
    return null;
}

// Processamento dos dados do formulário
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validação dos campos obrigatórios
    $erros['campo_nome'] = validarCampoObrigatorio($_POST['campo_nome'], 'Nome Completo');
    $erros['campo_data'] = validarCampoObrigatorio($_POST['campo_data'], 'Data de Nascimento');
    $erros['campo_sexo'] = validarCampoObrigatorio($_POST['campo_sexo'], 'Sexo');
    $erros['campo_materno'] = validarCampoObrigatorio($_POST['campo_materno'], 'Nome Materno');
    $erros['campo_cpf'] = validarCampoObrigatorio($_POST['campo_cpf'], 'CPF');
    $erros['campo_celular'] = validarCampoObrigatorio($_POST['campo_celular'], 'Telefone Celular');
    $erros['campo_fixo'] = validarCampoObrigatorio($_POST['campo_fixo'], 'Telefone Fixo');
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
        $erros['campo_data'] = validarDataNascimento($_POST['campo_data']);
        $dados['campo_data'] = htmlspecialchars($_POST['campo_data']);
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
        if (strlen($celularFormatado) == 13) {
           $dados['campo_celular'] = htmlspecialchars(preg_replace('/^(\d{2})(\d{2})(\d{5})(\d{4})$/', '(+$1)($2)$3-$4', $celularFormatado));
            $erros['campo_celular'] = validarCelular($dados['campo_celular']);
        } else {
            $erros['campo_celular'] = "Telefone celular inválido. Formato esperado: (+xx)(XX)XXXXX-XXXX.";
        }
    } else {
        $dados['campo_celular'] = htmlspecialchars($_POST['campo_celular']);
    }
    if (!empty($_POST['campo_fixo'])) {
        $fixoFormatado = preg_replace('/[^0-9]/', '', $_POST['campo_fixo']);
        if (strlen($fixoFormatado) == 12) {
          $dados['campo_fixo'] = htmlspecialchars(preg_replace('/^(\d{2})(\d{2})(\d{4})(\d{4})$/', '(+$1)($2)$3-$4', $fixoFormatado));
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
        // Armazenar os dados validados na sessão para que processo_cadastro.php possa acessá-los
        $_SESSION['dados_cadastro'] = $dados;

        // Incluir o arquivo processo_cadastro.php
        // Isso fará com que o código de processo_cadastro.php seja executado
        // no contexto atual, tendo acesso às variáveis aqui definidas.

        include 'processa_cadastro.php';
        exit(); // É importante sair após a inclusão/redirecionamento    
    }

} else {
    // Se o acesso não for por POST, redireciona para o formulário
    header("Location: cadastro.php");
    exit();
}

?>