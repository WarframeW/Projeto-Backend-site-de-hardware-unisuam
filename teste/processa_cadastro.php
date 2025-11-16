<?php
date_default_timezone_set('America/Sao_Paulo');

// Inclua seu arquivo de conexão com o banco de dados


// Verifica se os dados validados existem na sessão
if (isset($_SESSION['dados_cadastro'])) {
    $dadosParaInserir = $_SESSION['dados_cadastro'];
    
    include 'conexaodb/config.php';
  

    // Limpa os dados da sessão após recuperá-los
    unset($_SESSION['dados_cadastro']);

  
    try {
       
        $stmt = $pdo->prepare("INSERT INTO usuarios(nome, dataNasc, sexo, nomem, cpf, telefonec, telefonef, cep, rua, numero, complemento, bairro, cidade, uf, login, senha) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        // Hash da senha antes de inserir no banco de dados por segurança
        $senhaHash = password_hash($dadosParaInserir['campo_senha'], PASSWORD_DEFAULT);

        // Ajuste o formato da data para o banco de dados (AAAA-MM-DD)
        // strtotime() transforma uma data legível numa representação numérica.
        
        $dataNascimentoDB = date('Y-m-d', strtotime(str_replace('/', '-', $dadosParaInserir['campo_data'])));

        $stmt->execute([
            $dadosParaInserir['campo_nome'],
            $dataNascimentoDB,
            $dadosParaInserir['campo_sexo'],
            $dadosParaInserir['campo_materno'],
            $dadosParaInserir['campo_cpf'],
            $dadosParaInserir['campo_celular'],
            $dadosParaInserir['campo_fixo'],
            $dadosParaInserir['campo_cep'],
            $dadosParaInserir['campo_logradouro'],
            $dadosParaInserir['campo_no'],
            $dadosParaInserir['campo_complemento'],
            $dadosParaInserir['campo_bairro'],
            $dadosParaInserir['campo_cidade'],
            $dadosParaInserir['campo_uf'],
            $dadosParaInserir['campo_login'],
            $senhaHash // Senha hashada
        ]);




	// Obtém o ID do usuário recém-inserido
        // Isso é crucial para a chave estrangeira na tabela 'log'
        $idUsuarioInserido = $pdo->lastInsertId();

        // 2. INSERÇÃO NA TABELA 'log'
        // Prepara os dados para a tabela de log
        $loginLog = $dadosParaInserir['campo_login'];
        $nomeLog = $dadosParaInserir['campo_nome'];
        $cpfLog = $dadosParaInserir['campo_cpf'];
        $dataLog = date('Y-m-d'); // Data atual
        $horaLog = date('H:i:s'); // Hora atual
        $statusLog = 'Cadastro Sucesso'; // Status do log

        // Prepara a instrução SQL para inserir na tabela 'log'
        // ATENÇÃO: idlog deve ser AUTO_INCREMENT no banco de dados.
        // Se não for AUTO_INCREMENT, você precisará gerar um ID único aqui.
        // Assumindo AUTO_INCREMENT para idlog, removemos ele do INSERT.
        $stmtLog = $pdo->prepare("INSERT INTO log(login, nome, cpf, data_log, hora_log, status, usuarios_idusuario) VALUES (?, ?, ?, ?, ?, ?, ?)");


        $stmtLog->execute([
            $loginLog,
            $nomeLog,
            $cpfLog,
            $dataLog,
            $horaLog,
            $statusLog,
            $idUsuarioInserido // Usa o ID do usuário recém-inserido
        ]);

        echo "<h2>Cadastro realizado com sucesso e dados inseridos no banco de dados!</h2>";
        // Opcional: Redirecionar para uma página de sucesso
        header("Location: sucesso_cadastro.php");
        exit();

    } catch (PDOException $e) {
        // Lidar com erros de inserção no banco de dados
        echo "Erro ao inserir dados no banco de dados: " . $e->getMessage();
        // Opcional: Redirecionar de volta para o cadastro com uma mensagem de erro
        // $_SESSION['erros']['bd'] = "Erro ao cadastrar. Tente novamente.";
        // $_SESSION['dados'] = $dadosParaInserir; // Manter os dados para preencher o formulário
        // header("Location: cadastro.php");
        // exit();
    }

} else {
    // Se não houver dados na sessão, o acesso foi direto ou inválido
    echo "Acesso inválido ao processo de cadastro.";
    header("Location: cadastro.php"); // Redireciona de volta para o formulário
    exit();
}
?>