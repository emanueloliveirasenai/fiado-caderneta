<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = ""; 

// Lógica para capturar a mensagem de status da URL
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'exclusao_sucesso') {
        $mensagem = "Sucesso: Produto excluído com sucesso!";
    } elseif ($_GET['status'] == 'exclusao_erro') {
        $mensagem = "Erro ao excluir produto. Tente novamente.";
    } elseif ($_GET['status'] == 'erro_id') {
        $mensagem = "Erro: ID do produto não fornecido.";
    }
}

// Lógica para buscar todos os produtos
$sql_produtos = "SELECT id, nome, preco_venda FROM produtos ORDER BY nome ASC";
$resultado_produtos = $conn->query($sql_produtos);

$lista_produtos = [];

if ($resultado_produtos) {
    while($row = $resultado_produtos->fetch_assoc()) {
        $lista_produtos[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Produtos</title>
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
        <h2>Gerenciar Produtos Cadastrados</h2>
        
        <?php 
        // Bloco para exibir mensagens de status
        if (!empty($mensagem)) {
            // Se a mensagem contiver "Sucesso", usa a classe 'sucesso', senão usa 'erro'.
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <div class="tabela-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome do Produto</th>
                        <th>Preço de Venda</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($lista_produtos) > 0): ?>
                        <?php foreach ($lista_produtos as $produto): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($produto['id']); ?></td>
                                <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                                <td>R$ <?php echo number_format($produto['preco_venda'], 2, ',', '.'); ?></td>
                                <td class="coluna-acoes">
                                    <a href="editar_produto.php?id=<?php echo $produto['id']; ?>" class="btn-acao btn-editar">Editar</a>
                                    <a href="excluir_produto.php?id=<?php echo $produto['id']; ?>" class="btn-acao btn-excluir" onclick="return confirm('Tem certeza que deseja excluir este produto?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4">Nenhum produto cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>