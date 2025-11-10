<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = ""; 

// Lógica para capturar a mensagem de status da URL após uma ação de Excluir
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'exclusao_sucesso') {
        $mensagem = "Sucesso: Cliente e suas transações excluídas com sucesso!";
    } elseif ($_GET['status'] == 'exclusao_erro') {
        $mensagem = "Erro: Não foi possível excluir o cliente ou as transações. Tente novamente.";
    } elseif ($_GET['status'] == 'erro_id') {
        $mensagem = "Erro: ID do cliente não fornecido.";
    }
}

// Lógica para buscar todos os clientes para a tabela
$sql_clientes = "SELECT id, nome, telefone FROM clientes ORDER BY nome ASC";
$resultado_clientes = $conn->query($sql_clientes);

$lista_clientes = [];

if ($resultado_clientes) {
    while($row = $resultado_clientes->fetch_assoc()) {
        $lista_clientes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Clientes</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
</head>
<body>
    <nav>
        <ul>
            <li><a href="cadastrar_cliente.php">Cadastrar Clientes</a></li>
            <li><a href="cadastrar_produto.php">Cadastrar Produtos</a></li>
            <li><a href="gerenciar_clientes.php">Gerenciar Clientes</a></li>
            <li><a href="gerenciar_produtos.php">Gerenciar Produtos</a></li>
            <li><a href="dashboard.php">Página Inicial</a></li>
        </ul>
    </nav>

    <main>
        <h2>Gerenciar Clientes Cadastrados</h2>
        
        <?php 
        // Bloco para exibir mensagens de status
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome do Cliente</th>
                        <th>Telefone</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($lista_clientes) > 0): ?>
                        <?php foreach ($lista_clientes as $cliente): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['nome']); ?></td>
                                <td><?php echo htmlspecialchars($cliente['telefone']); ?></td>
                                <td class="coluna-acoes">
                                    <a href="editar_cliente.php?id=<?php echo $cliente['id']; ?>" class="btn-acao btn-editar">Editar</a>
                                    <a href="excluir_cliente.php?id=<?php echo $cliente['id']; ?>" class="btn-acao btn-excluir" onclick="return confirm('ATENÇÃO: Excluir o cliente também excluirá todas as suas transações. Tem certeza?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Nenhum cliente cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>   