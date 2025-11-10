<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = "";
$cliente_info = null; 

// ----------------------------------------------------
// LÓGICA DE ATUALIZAÇÃO (UPDATE)
// ----------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');

    if (empty($nome) || empty($telefone)) {
        $mensagem = "Erro: Nome e Telefone são obrigatórios.";
    } else {
        
        $sql = "UPDATE clientes SET nome = ?, telefone = ? WHERE id = ?";

        if ($stmt = $conn->prepare($sql)) {
            // Vincula os parâmetros: s (string), s (string), i (integer)
            $stmt->bind_param("ssi", $nome, $telefone, $id); 

            if ($stmt->execute()) {
                $mensagem = "Sucesso: Cliente '$nome' atualizado com sucesso!";
                // Mantém o ID para recarregar os dados na próxima busca
                $_GET['id'] = $id; 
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
$id_busca = $_GET['id'] ?? $_POST['id'] ?? null;

if (empty($id_busca) || !is_numeric($id_busca)) {
    // Se o ID não for válido, volta para a lista
    header("Location: gerenciar_clientes.php");
    exit();
}

$sql_busca = "SELECT id, nome, telefone FROM clientes WHERE id = ?";

if ($stmt_busca = $conn->prepare($sql_busca)) {
    $stmt_busca->bind_param("i", $id_busca);
    $stmt_busca->execute();
    $resultado = $stmt_busca->get_result();

    if ($resultado->num_rows > 0) {
        $cliente_info = $resultado->fetch_assoc();
    } else {
        // Cliente não existe mais
        header("Location: gerenciar_clientes.php");
        exit();
    }
    $stmt_busca->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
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
        <h2>Editar Cliente: <?php echo htmlspecialchars($cliente_info['nome'] ?? 'N/A'); ?></h2>
        
        <?php 
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <form action="editar_cliente.php" method="post" class="form-cadastro">
            
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($cliente_info['id'] ?? ''); ?>">

            <label for="nome">Nome do Cliente:</label>
            <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($cliente_info['nome'] ?? ''); ?>">

            <label for="telefone">Telefone:</label>
            <input type="text" id="telefone" name="telefone" required value="<?php echo htmlspecialchars($cliente_info['telefone'] ?? ''); ?>">

            <button type="submit">Atualizar Cliente</button>
            <a href="gerenciar_clientes.php" class="btn-acao btn-editar" style="display: block; margin-top: 15px; text-align: center; background-color: #777;">Voltar para Gerenciamento</a>
        </form>
    </main>
</body>
</html>