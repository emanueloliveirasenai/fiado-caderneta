<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = ""; 

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    
    // 1. Captura e limpeza dos dados
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    // 2. Validação básica
    if (empty($nome) || empty($telefone)) {
        $mensagem = "Erro: Nome e Telefone são obrigatórios.";
    } else {
        
        // 3. Preparação da Consulta SQL (Segurança)
        $sql = "INSERT INTO clientes (nome, telefone) VALUES (?, ?)";

        // Prepara a declaração
        if ($stmt = $conn->prepare($sql)) {
            
            // Vincula os parâmetros: 'ss' (Strings)
            $stmt->bind_param("ss", $nome, $telefone);

            // 4. Executa a Consulta e Trata o Resultado
            if ($stmt->execute()) {
                $mensagem = "Sucesso: Cliente '$nome' cadastrado com sucesso!";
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
    <title>Cadastrar Cliente</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
    <link rel="icon" type="image/png" href="imgs/pin.PNG">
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

    <main class="main-cadastro">
        <h2>Cadastro de Novo Cliente</h2>
        
        <?php 
        // Aqui mostramos a mensagem de sucesso/erro
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <form action="cadastrar_cliente.php" method="post" class="form-cadastro">
            
            <label for="nome">Nome do Cliente:</label>
            <input type="text" id="nome" name="nome" required>

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" required>

            <button type="submit">Salvar Cliente</button>
        </form>
    </main>
    
</body>
</html>