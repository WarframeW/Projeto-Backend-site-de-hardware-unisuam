<?php
session_start();
require_once '../conexaodb/config.php';

if (!isset($_SESSION['usuario_logado']) || $_SESSION['usuario_logado']['tipo'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$aba = isset($_GET['aba']) ? $_GET['aba'] : 'usuarios';




// Buscar todos os usuários
try {
    $stmt = $pdo->query("SELECT id_usuario, nome FROM usuarios");
    $lista_usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar usuários: " . $e->getMessage());
}



// Buscar todos os logs
try {
    $stmt = $pdo->query("SELECT * FROM log ORDER BY data_log DESC, hora_log DESC");
    $lista_logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao buscar logs: " . $e->getMessage());
}


$stmt = $pdo->query("
    SELECT f.CODFUNCIONARIO, f.nome AS nome_funcionario, d.nome AS nome_departamento
    FROM funcionario f
    JOIN departamento d ON f.departamento_id = d.ID
    ORDER BY f.CODFUNCIONARIO DESC
");






if ($aba == 'ver_funcionario' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT f.*, d.nome AS departamento 
                           FROM funcionario f 
                           LEFT JOIN departamento d ON f.departamento_id = d.ID 
                           WHERE f.CODFUNCIONARIO = ?");
    $stmt->execute([$id]);
    $funcionarioSelecionado = $stmt->fetch();
}


?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link rel="stylesheet" type="text/css" href="../css/perfil.css" />
    <title>Admin - Techbox</title>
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
                    <a href="../logout.php"><button><i class="bi bi-box-arrow-right"></i></button></a>
                </div>
            </div>
        </section>
    </header>

    <main>
        <nav>
            <a href="?aba=usuarios" class="<?= $aba == 'usuarios' ? 'active' : '' ?>">Usuários</a>
            <a href="?aba=logs" class="<?= $aba == 'logs' ? 'active' : '' ?>">Logs</a>
            <a href="?aba=compras" class="<?= $aba == 'compras' ? 'active' : '' ?>">Compras</a>
            <a href="?aba=funcionarios" class="<?= $aba == 'funcionarios' ? 'active' : '' ?>">Funcionários</a>
            <a href="?aba=adicionar_produto" class="<?= $aba == 'adicionar_produto' ? 'active' : '' ?>">Adicionar Produto</a>
        </nav>


        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'usuario_atualizado'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Usuário atualizado com sucesso!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] === 'usuario_excluido'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Usuário excluído com sucesso!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
            </div>
        <?php endif; ?>

        <?php
        // Carrega departamentos para usar no modal
        $departamentos = [];
        try {
            $stmt = $pdo->query("SELECT * FROM DEPARTAMENTO ORDER BY nome");
            $departamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Erro ao buscar departamentos: " . $e->getMessage());
        }
        ?>




        <?php
        if ($aba == 'funcionarios') {
            try {
                $stmt = $pdo->query("SELECT f.*, d.nome AS departamento
                             FROM funcionario f
                             LEFT JOIN departamento d ON f.departamento_id = d.ID
                             ORDER BY f.CODFUNCIONARIO DESC");
                $funcionarios = $stmt->fetchAll();
            } catch (PDOException $e) {
                die("Erro ao carregar funcionários: " . $e->getMessage());
            }
        }
        ?>


        <section class="conteudo mt-3">
            <?php if ($aba == 'usuarios'): ?>
                <h2>Lista de Usuários</h2>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nome Completo</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lista_usuarios as $usuario): ?>
                            <tr>
                                <td><?= htmlspecialchars($usuario['nome']) ?></td>
                                <td>
                                    <a href="?aba=ver_usuario&id=<?= $usuario['id_usuario'] ?>" class="btn btn-primary btn-sm">Ver Mais</a>
                                    <a href="?aba=editar_usuario&id=<?= $usuario['id_usuario'] ?>" class="btn btn-warning btn-sm">Atualizar</a>
                                    <!-- Botão que abre o modal -->
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalExcluir<?= $usuario['id_usuario'] ?>">
                                        Excluir
                                    </button>

                                    <!-- Modal de confirmação -->
                                    <div class="modal fade" id="modalExcluir<?= $usuario['id_usuario'] ?>" tabindex="-1" aria-labelledby="modalExcluirLabel<?= $usuario['id_usuario'] ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title" id="modalExcluirLabel<?= $usuario['id_usuario'] ?>">Confirmar Exclusão</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Tem certeza que deseja excluir o usuário <strong><?= htmlspecialchars($usuario['nome']) ?></strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <a href="../excluir_usuario.php?id=<?= $usuario['id_usuario'] ?>" class="btn btn-danger">Sim, Excluir</a>

                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                </td>
                            </tr>

                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php elseif ($aba == 'ver_usuario' && isset($_GET['id'])): ?>
                <?php
                $id_detalhe = $_GET['id'];
                try {
                    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
                    $stmt->execute([$id_detalhe]);
                    $usuario_detalhado = $stmt->fetch(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    die("Erro ao buscar detalhes do usuário: " . $e->getMessage());
                }
                ?>

                <?php if ($usuario_detalhado): ?>
                    <h2 class="mb-4">Detalhes do Usuário</h2>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="row">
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

                                foreach ($usuario_detalhado as $campo => $valor):
                                    if (isset($nomes_amigaveis[$campo])): ?>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-bold"><?= $nomes_amigaveis[$campo] ?>:</label>
                                            <div class="form-control bg-light"><?= htmlspecialchars($valor) ?></div>
                                        </div>
                                <?php endif;
                                endforeach; ?>
                            </div>
                            <div class="mt-4">
                                <a href="?aba=usuarios" class="btn btn-secondary">Voltar</a>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <p>Usuário não encontrado.</p>
                <?php endif; ?>


            <?php elseif ($aba == 'editar_usuario' && isset($_GET['id'])): ?>
                <?php
                $id_editar = $_GET['id'];
                try {
                    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id_usuario = ?");
                    $stmt->execute([$id_editar]);
                    $usuario_editar = $stmt->fetch(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    die("Erro ao buscar dados para edição: " . $e->getMessage());
                }
                ?>

                <?php if ($usuario_editar): ?>
                    <h2 class="mb-4">Atualizar Informações do Usuário</h2>

                    <form action="../atualizar_usuario.php" method="post">
                        <input type="hidden" name="id_usuario" value="<?= $usuario_editar['id_usuario'] ?>">

                        <div class="row">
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
                                'login' => 'Login',
                                'senha' => 'Senha'
                            ];

                            foreach ($nomes_amigaveis as $campo => $label): ?>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold"><?= $label ?>:</label>
                                    <input type="<?= $campo === 'senha' ? 'password' : 'text' ?>"
                                        name="<?= $campo ?>"
                                        class="form-control"
                                        value="<?= htmlspecialchars($usuario_editar[$campo]) ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success">Salvar Alterações</button>
                            <a href="?aba=usuarios" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                <?php else: ?>
                    <p>Usuário não encontrado.</p>
                <?php endif; ?>



            <?php elseif ($aba == 'logs'): ?>
                <h2>Logs do Sistema</h2>

                <?php if (!empty($lista_logs)): ?>
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>Login</th>
                                <th>Nome</th>
                                <th>CPF</th>
                                <th>Data</th>
                                <th>Hora</th>
                                <th>Status</th>
                                <th>ID Usuário</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lista_logs as $log): ?>
                                <tr>
                                    <td><?= htmlspecialchars($log['login']) ?></td>
                                    <td><?= htmlspecialchars($log['nome']) ?></td>
                                    <td><?= htmlspecialchars($log['cpf']) ?></td>
                                    <td><?= htmlspecialchars($log['data_log']) ?></td>
                                    <td><?= htmlspecialchars($log['hora_log']) ?></td>
                                    <td><?= htmlspecialchars($log['status']) ?></td>
                                    <td><?= htmlspecialchars($log['usuarios_idusuario']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Nenhum log encontrado.</p>
                <?php endif; ?>


            <?php elseif ($aba == 'compras'): ?>
                <h2>Compras Realizadas</h2>
                <p>Em construção.</p>

            <?php elseif ($aba == 'funcionarios'): ?>

                <h2>Gerenciar Funcionários</h2>

                <!-- Botão para adicionar -->
                <button type="button" class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalAdicionarFuncionario">
                    Adicionar Funcionário
                </button>

                <!-- Tabela -->
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Nome</th>
                            <th>Departamento</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($funcionarios as $funcionario): ?>
                            <tr>
                                <td><?= htmlspecialchars($funcionario['nome']) ?></td>
                                <td><?= htmlspecialchars($funcionario['departamento']) ?></td>
                                <td>
                                    <!-- Botão Ver Mais -->
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalVerMaisFuncionario<?= $funcionario['CODFUNCIONARIO'] ?>">
                                        Ver Mais
                                    </button>

                                    <!-- Modal Ver Mais -->
                                    <div class="modal fade" id="modalVerMaisFuncionario<?= $funcionario['CODFUNCIONARIO'] ?>" tabindex="-1" aria-labelledby="modalVerMaisFuncionarioLabel<?= $funcionario['CODFUNCIONARIO'] ?>" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-primary text-white">
                                                    <h5 class="modal-title" id="modalVerMaisFuncionarioLabel<?= $funcionario['CODFUNCIONARIO'] ?>">Detalhes do Funcionário</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>Nome:</strong> <?= htmlspecialchars($funcionario['nome']) ?></p>
                                                    <p><strong>Usuário:</strong> <?= htmlspecialchars($funcionario['usuario']) ?></p>
                                                    <p><strong>Departamento:</strong> <?= htmlspecialchars($funcionario['departamento']) ?></p>
                                                    <!-- Senha não deve ser exibida -->
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Botão Atualizar -->
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditarFuncionario<?= $funcionario['CODFUNCIONARIO'] ?>">
                                        Atualizar
                                    </button>

                                    <!-- Modal Atualizar Funcionário -->
                                    <div class="modal fade" id="modalEditarFuncionario<?= $funcionario['CODFUNCIONARIO'] ?>" tabindex="-1" aria-labelledby="modalEditarFuncionarioLabel<?= $funcionario['CODFUNCIONARIO'] ?>" aria-hidden="true">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <form method="POST" action="../atualizar_funcionario.php">
                                                    <div class="modal-header bg-warning text-white">
                                                        <h5 class="modal-title" id="modalEditarFuncionarioLabel<?= $funcionario['CODFUNCIONARIO'] ?>">Atualizar Funcionário</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                    </div>

                                                    <div class="modal-body">
                                                        <input type="hidden" name="id" value="<?= htmlspecialchars($funcionario['CODFUNCIONARIO']) ?>">

                                                        <div class="mb-3">
                                                            <label for="nome<?= $funcionario['CODFUNCIONARIO'] ?>" class="form-label">Nome:</label>
                                                            <input type="text" class="form-control" id="nome<?= $funcionario['CODFUNCIONARIO'] ?>" name="nome" value="<?= htmlspecialchars($funcionario['nome']) ?>" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="usuario<?= $funcionario['CODFUNCIONARIO'] ?>" class="form-label">Usuário:</label>
                                                            <input type="text" class="form-control" id="usuario<?= $funcionario['CODFUNCIONARIO'] ?>" name="usuario" value="<?= htmlspecialchars($funcionario['usuario']) ?>" required>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="senha<?= $funcionario['CODFUNCIONARIO'] ?>" class="form-label">Nova Senha (opcional):</label>
                                                            <input type="password" class="form-control" id="senha<?= $funcionario['CODFUNCIONARIO'] ?>" name="senha" placeholder="Digite uma nova senha se quiser trocar">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label for="departamento_id<?= $funcionario['CODFUNCIONARIO'] ?>" class="form-label">Departamento:</label>
                                                            <select class="form-select" id="departamento_id<?= $funcionario['CODFUNCIONARIO'] ?>" name="departamento_id" required>
                                                                <?php foreach ($departamentos as $dep): ?>
                                                                    <option value="<?= $dep['ID'] ?>" <?= $dep['ID'] == $funcionario['departamento_id'] ? 'selected' : '' ?>>
                                                                        <?= htmlspecialchars($dep['nome']) ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                        <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>


                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#modalExcluirFuncionario<?= $funcionario['CODFUNCIONARIO'] ?>">Excluir</button>

                                    <!-- Modal de exclusão -->
                                    <div class="modal fade" id="modalExcluirFuncionario<?= $funcionario['CODFUNCIONARIO'] ?>" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header bg-danger text-white">
                                                    <h5 class="modal-title">Confirmar Exclusão</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                                                </div>
                                                <div class="modal-body">
                                                    Tem certeza que deseja excluir <strong><?= htmlspecialchars($funcionario['nome']) ?></strong>?
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                    <a href="../excluir_funcionario.php?id=<?= $funcionario['CODFUNCIONARIO'] ?>" class="btn btn-danger">Sim, Excluir</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>



                <!-- Modal Adicionar Funcionário -->
                <div class="modal fade" id="modalAdicionarFuncionario" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog">
                        <form method="POST" action="../adicionar_funcionario.php" class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title">Adicionar Funcionário</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Nome:</label>
                                    <input type="text" name="nome" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Usuário:</label>
                                    <input type="text" name="usuario" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Senha:</label>
                                    <input type="password" name="senha" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label>Departamento:</label>
                                    <select name="departamento_id" class="form-control" required>
                                        <?php
                                        $departamentos = $pdo->query("SELECT * FROM departamento")->fetchAll();
                                        foreach ($departamentos as $d) {
                                            echo "<option value='{$d['ID']}'>{$d['nome']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Salvar</button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </form>
                    </div>
                </div>








            <?php elseif ($aba == 'adicionar_produto'): ?>
                <h2>Adicionar Novo Produto</h2>
                <p>Formulário a ser adicionado.</p>

            <?php else: ?>
                <p>Aba inválida.</p>
            <?php endif; ?>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>