<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = "";
$produto_atual = null; 

// ----------------------------------------------------
// LÓGICA DE EDIÇÃO (UPDATE)
// ----------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $preco = str_replace(',', '.', trim($_POST['preco'] ?? ''));

    if (empty($nome) || empty($preco) || !is_numeric($preco) || $preco <= 0) {
        $mensagem = "Erro: Nome e Preço de Venda válidos são obrigatórios.";
    } else {
        
        $sql = "UPDATE produtos SET nome = ?, preco_venda = ? WHERE id = ?";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("sdi", $nome, $preco, $id); // s (string), d (double), i (integer)

            if ($stmt->execute()) {
                $mensagem = "Sucesso: Produto '$nome' atualizado com sucesso!";
                // O código continua para recarregar os dados atualizados abaixo
            } else {
                $mensagem = "Erro ao atualizar: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

// ----------------------------------------------------
// LÓGICA DE BUSCA (GET) - Para pré-preencher o formulário
// ----------------------------------------------------
if (isset($_GET['id']) || (isset($_POST['id']) && !empty($mensagem))) {
    $id_busca = $_GET['id'] ?? $_POST['id'];

    $sql_busca = "SELECT id, nome, preco_venda FROM produtos WHERE id = ?";
    
    if ($stmt_busca = $conn->prepare($sql_busca)) {
        $stmt_busca->bind_param("i", $id_busca);
        $stmt_busca->execute();
        $resultado = $stmt_busca->get_result();

        if ($resultado->num_rows > 0) {
            $produto_atual = $resultado->fetch_assoc();
        } else {
            $mensagem = "Erro: Produto não encontrado.";
            header("Location: gerenciar_produtos.php");
            exit();
        }
        $stmt_busca->close();
    }
} else {
    // Se não houver ID na URL
    header("Location: gerenciar_produtos.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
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
        <h2>Editar Produto: <?php echo htmlspecialchars($produto_atual['nome'] ?? 'Erro'); ?></h2>
        
        <?php 
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <form action="editar_produto.php" method="post" class="form-cadastro">
            
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($produto_atual['id'] ?? ''); ?>">

            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($produto_atual['nome'] ?? ''); ?>">

            <label for="preco">Preço de Venda (R$):</label>
            <input type="text" id="preco" name="preco" required value="<?php echo htmlspecialchars($produto_atual['preco_venda'] ?? ''); ?>">

            <button type="submit">Atualizar Produto</button>
            <a href="gerenciar_produtos.php" class="btn-acao btn-editar" style="display: block; margin-top: 15px; text-align: center; background-color: #777;">Voltar</a>
        </form>
    </main>
</body>
</html>