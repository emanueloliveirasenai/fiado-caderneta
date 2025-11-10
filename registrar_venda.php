<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = ""; 
$lista_clientes = [];
$lista_produtos = [];

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    
    $cliente_id = $_POST['cliente_id'] ?? '';
    $produtos_selecionados = $_POST['produtos'] ?? [];
    $descricao_geral = trim($_POST['descricao'] ?? '');

    $valor_total_venda = 0;
    $itens_vendidos = [];

    foreach ($produtos_selecionados as $produto_id => $quantidade) {
        $quantidade = (int)$quantidade;

        if ($quantidade > 0) {
            
            $sql_preco = "SELECT nome, preco_venda FROM produtos WHERE id = ?";
            if ($stmt_preco = $conn->prepare($sql_preco)) {
                $stmt_preco->bind_param("i", $produto_id);
                $stmt_preco->execute();
                $resultado_preco = $stmt_preco->get_result();
                
                if ($resultado_preco->num_rows > 0) {
                    $produto = $resultado_preco->fetch_assoc();
                    $preco_unitario = $produto['preco_venda'];
                    $subtotal = $preco_unitario * $quantidade;
                    
                    $valor_total_venda += $subtotal;
                    
                    $itens_vendidos[] = [
                        'nome' => $produto['nome'],
                        'quantidade' => $quantidade
                    ];
                }
                $stmt_preco->close();
            }
        }
    }

    if (empty($cliente_id)) {
        $mensagem = "Erro: Selecione um cliente para lançar a venda.";
    } elseif ($valor_total_venda <= 0) {
        $mensagem = "Erro: Selecione pelo menos um item com quantidade válida.";
    } else {
        
        $descricao_itens = "";
        foreach ($itens_vendidos as $item) {
            $descricao_itens .= "{$item['quantidade']}x {$item['nome']}, ";
        }
        $descricao_final = "Venda: " . rtrim($descricao_itens, ', ') . ". " . $descricao_geral;

        $tipo = 'VENDA'; 
        
        $sql = "INSERT INTO transacoes (cliente_id, tipo, valor, descricao) VALUES (?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("isds", $cliente_id, $tipo, $valor_total_venda, $descricao_final);

            if ($stmt->execute()) {
                header("Location: dashboard.php?status=venda_sucesso");
                exit();
            } else {
                $mensagem = "Erro ao lançar venda: " . $stmt->error;
            }

            $stmt->close();
        } else {
            $mensagem = "Erro de preparação SQL: " . $conn->error;
        }
    }
}

$sql_clientes = "SELECT id, nome FROM clientes ORDER BY nome ASC";
$resultado_clientes = $conn->query($sql_clientes);

if ($resultado_clientes && $resultado_clientes->num_rows > 0) {
    while($row = $resultado_clientes->fetch_assoc()) {
        $lista_clientes[] = $row;
    }
}

$sql_produtos = "SELECT id, nome, preco_venda FROM produtos ORDER BY nome ASC";
$resultado_produtos = $conn->query($sql_produtos);

if ($resultado_produtos && $resultado_produtos->num_rows > 0) {
    while($row = $resultado_produtos->fetch_assoc()) {
        $lista_produtos[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venda</title>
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
        <h2>Registro de Nova Venda</h2>
        
        <?php 
        if (!empty($mensagem)) {
            $classe = (strpos($mensagem, 'Sucesso') !== false) ? 'sucesso' : 'erro';
            echo '<p class="' . $classe . '">' . $mensagem . '</p>';
        }
        ?>

        <form action="registrar_venda.php" method="post" class="form-cadastro">
            
            <label for="cliente_id">Selecione o Cliente:</label>
            <select id="cliente_id" name="cliente_id" required>
                <option value="">-- Selecione --</option>
                <?php foreach ($lista_clientes as $cliente): ?>
                    <option value="<?php echo $cliente['id']; ?>">
                        <?php echo htmlspecialchars($cliente['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label style="margin-top: 15px;">Produtos a Lançar:</label>
            <div class="lista-produtos-venda">
                <?php if (count($lista_produtos) > 0): ?>
                    <?php foreach ($lista_produtos as $produto): ?>
                        <div class="item-venda">
                            <span class="nome-produto"><?php echo htmlspecialchars($produto['nome']); ?></span>
                            <span class="preco-produto">R$ <?php echo number_format($produto['preco_venda'], 2, ',', '.'); ?></span>
                            
                            <input type="number" 
                                   name="produtos[<?php echo $produto['id']; ?>]" 
                                   min="0" 
                                   value="0" 
                                   class="campo-quantidade">
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="erro">Nenhum produto cadastrado. Cadastre produtos antes de lançar vendas.</p>
                <?php endif; ?>
            </div>

            <label for="descricao">Descrição Adicional (Opcional):</label>
            <input type="text" id="descricao" name="descricao" placeholder="Informação extra para a venda">

            <button type="submit">Lançar Venda (Fiado)</button>
        </form>
    </main>
</body>
</html>