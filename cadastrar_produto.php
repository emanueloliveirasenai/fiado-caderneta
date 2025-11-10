<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = ""; 

// Lógica de Salvamento do Produto
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    
    // 1. Captura e limpeza dos dados
    $nome = trim($_POST['nome'] ?? '');
    $preco = str_replace(',', '.', trim($_POST['preco'] ?? '')); // Troca vírgula por ponto para o MySQL

    // 2. Validação básica
    if (empty($nome) || empty($preco) || !is_numeric($preco) || $preco <= 0) {
        $mensagem = "Erro: Nome e Preço de Venda válidos são obrigatórios.";
    } else {
        
        // 3. Preparação da Consulta SQL
        $sql = "INSERT INTO produtos (nome, preco_venda) VALUES (?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            // Vincula os parâmetros: 'sd' = String (Nome), Double (Preço)
            $stmt->bind_param("sd", $nome, $preco);

            // 4. Executa a Consulta
            if ($stmt->execute()) {
                $mensagem = "Sucesso: Produto '$nome' cadastrado com sucesso!";
            } else {
                $mensagem = "Erro ao cadastrar: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $mensagem = "Erro de preparação SQL: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Produto</title>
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
        <h2>Cadastro de Novo Produto</h2>
        
        <?php 
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <form action="cadastrar_produto.php" method="post" class="form-cadastro">
            
            <label for="nome">Nome do Produto:</label>
            <input type="text" id="nome" name="nome" required placeholder="Ex: Tela iPhone 11">

            <label for="preco">Preço de Venda (R$):</label>
            <input type="text" id="preco" name="preco" required placeholder="Ex: 150.50">

            <button type="submit">Salvar Produto</button>
        </form>
    </main>
</body>
</html>