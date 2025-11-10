<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = ""; 
$lista_clientes = [];

// ===============================================
// 1. Lógica de Salvamento do Pagamento
// ===============================================
if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    
    $cliente_id = $_POST['cliente_id'] ?? '';
    $valor_pago = str_replace(',', '.', trim($_POST['valor'] ?? ''));
    $tipo = 'PAGAMENTO'; // CHAVE: O tipo é PAGAMENTO
    
    // O valor deve ser negativo para abater a dívida
    if (is_numeric($valor_pago) && $valor_pago > 0) {
        $valor_transacao = -$valor_pago;
    } else {
        $valor_transacao = 0;
    }

    // Validação
    if (empty($cliente_id) || $valor_transacao >= 0) {
        $mensagem = "Erro: Selecione um cliente e insira um valor de pagamento válido.";
    } else {
        
        $sql = "INSERT INTO transacoes (cliente_id, tipo, valor, descricao) VALUES (?, ?, ?, ?)";
        $descricao = "Pagamento Recebido"; // Descrição padrão para pagamentos

        if ($stmt = $conn->prepare($sql)) {
            // 'isds' = Integer (ID), String (TIPO), Double (VALOR), String (DESCRIÇÃO)
            $stmt->bind_param("isds", $cliente_id, $tipo, $valor_transacao, $descricao);

            if ($stmt->execute()) {
                header("Location: dashboard.php?status=pagamento_sucesso");
                exit();
            } else {
                $mensagem = "Erro ao registrar pagamento: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $mensagem = "Erro de preparação SQL: " . $conn->error;
        }
    }
}

// ===============================================
// 2. Lógica de Busca de Clientes (para o Formulário)
// ===============================================
$sql_clientes = "SELECT id, nome FROM clientes ORDER BY nome ASC";
$resultado_clientes = $conn->query($sql_clientes);

if ($resultado_clientes && $resultado_clientes->num_rows > 0) {
    while($row = $resultado_clientes->fetch_assoc()) {
        $lista_clientes[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registrar Pagamento</title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
    <style>
        /* CSS Específico - Centralização e Cores de Pagamento */
        .form-pagamento h2 { color: var(--cor-destaque-valor); }
        .form-pagamento button { background-color: var(--cor-destaque-valor); }
        .form-pagamento button:hover { background-color: #1e8449; } /* Verde mais escuro */
    </style>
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
        <h2>Registro de Pagamento</h2>
        
        <?php 
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <form action="registrar_pagamento.php" method="post" class="form-cadastro form-pagamento">
            
            <label for="cliente_id">Cliente que está Pagando:</label>
            <select id="cliente_id" name="cliente_id" required>
                <option value="">-- Selecione --</option>
                <?php foreach ($lista_clientes as $cliente): ?>
                    <option value="<?php echo $cliente['id']; ?>">
                        <?php echo htmlspecialchars($cliente['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="valor" style="margin-top: 15px;">Valor do Pagamento (R$):</label>
            <input type="text" id="valor" name="valor" required placeholder="Ex: 100.00">

            <button type="submit">Confirmar Pagamento</button>
        </form>
    </main>
</body>
</html>