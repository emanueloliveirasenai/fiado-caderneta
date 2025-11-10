<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = "";
$cliente_id = $_GET['id'] ?? null;
$cliente_info = null;
$transacoes = [];
$saldo_atual = 0.00;

if (empty($cliente_id) || !is_numeric($cliente_id)) {
    // Se o ID não for fornecido, redireciona para a dashboard
    header("Location: dashboard.php");
    exit();
}

// ----------------------------------------------------
// 1. BUSCA INFORMAÇÕES DO CLIENTE E SALDO ATUAL
// ----------------------------------------------------

$sql_info = "
    SELECT 
        c.nome, 
        c.telefone,
        COALESCE(SUM(t.valor), 0.00) AS saldo_atual
    FROM clientes c
    LEFT JOIN transacoes t ON c.id = t.cliente_id
    WHERE c.id = ?
    GROUP BY c.id, c.nome, c.telefone
";

if ($stmt_info = $conn->prepare($sql_info)) {
    $stmt_info->bind_param("i", $cliente_id);
    $stmt_info->execute();
    $resultado_info = $stmt_info->get_result();

    if ($resultado_info->num_rows > 0) {
        $cliente_info = $resultado_info->fetch_assoc();
        $saldo_atual = $cliente_info['saldo_atual'];
    } else {
        header("Location: dashboard.php?status=cliente_nao_encontrado");
        exit();
    }
    $stmt_info->close();
}


// ----------------------------------------------------
// 2. BUSCA TODAS AS TRANSAÇÕES PARA O EXTRATO
// ----------------------------------------------------

$sql_transacoes = "
    SELECT 
        id, 
        tipo, 
        valor, 
        descricao, 
        DATE_FORMAT(data_registro, '%d/%m/%Y %H:%i') AS data_formatada
    FROM transacoes
    WHERE cliente_id = ?
    ORDER BY data_registro DESC
";

if ($stmt_transacoes = $conn->prepare($sql_transacoes)) {
    $stmt_transacoes->bind_param("i", $cliente_id);
    $stmt_transacoes->execute();
    $resultado_transacoes = $stmt_transacoes->get_result();

    if ($resultado_transacoes) {
        while($row = $resultado_transacoes->fetch_assoc()) {
            $transacoes[] = $row;
        }
    }
    $stmt_transacoes->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Extrato - <?php echo htmlspecialchars($cliente_info['nome'] ?? 'Cliente'); ?></title>
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
    <style>
        /* Estilo para a tabela de extrato */
        .extrato-container { margin-top: 20px; }
        .extrato-tabela th:nth-child(3), .extrato-tabela td:nth-child(3) { text-align: right; }
        .valor-positivo { color: var(--cor-texto); }
        .valor-negativo { color: #c0392b; font-weight: bold; }
        .saldo-total { margin-top: 20px; font-size: 24px; font-weight: bold; }
        .saldo-total.quitado { color: var(--cor-destaque-valor); }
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
        <h2>Extrato de Conta: <?php echo htmlspecialchars($cliente_info['nome'] ?? 'Cliente'); ?></h2>
        
        <p>Telefone: <?php echo htmlspecialchars($cliente_info['telefone'] ?? 'N/A'); ?></p>
        
        <?php 
        $saldo_classe = ($saldo_atual <= 0) ? 'quitado' : 'erro';
        $saldo_texto = ($saldo_atual <= 0) ? 'QUITADO' : 'EM DÉBITO';
        ?>

        <div class="saldo-total <?php echo $saldo_classe; ?>">
            SALDO ATUAL: R$ <?php echo number_format($saldo_atual, 2, ',', '.'); ?> (<?php echo $saldo_texto; ?>)
        </div>

        <div class="extrato-container">
            <h3>Histórico de Transações (<?php echo count($transacoes); ?>)</h3>

            <table class="extrato-tabela">
                <thead>
                    <tr>
                        <th>Data/Hora</th>
                        <th>Tipo</th>
                        <th style="text-align: right;">Valor</th>
                        <th>Descrição</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($transacoes) > 0): ?>
                        <?php foreach ($transacoes as $transacao): 
                            $is_venda = $transacao['tipo'] == 'VENDA';
                            $valor_formatado_transacao = number_format(abs($transacao['valor']), 2, ',', '.');
                            $cor_valor = $is_venda ? 'valor-positivo' : 'valor-negativo';
                            $prefixo = $is_venda ? '+' : '-';
                        ?>
                            <tr>
                                <td><?php echo $transacao['data_formatada']; ?></td>
                                <td><?php echo htmlspecialchars($transacao['tipo']); ?></td>
                                <td class="<?php echo $cor_valor; ?>" style="text-align: right;">
                                    <?php echo $prefixo . ' R$ ' . $valor_formatado_transacao; ?>
                                </td>
                                <td><?php echo htmlspecialchars($transacao['descricao']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">Nenhuma transação registrada para este cliente.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="botoes-rodape-extrato">
            
            <button onclick="window.print()" class="btn-acao btn-imprimir">
                Imprimir / Gerar PDF
            </button>
            
            <a href="dashboard.php" class="btn-acao btn-voltar-extrato">
                Voltar para Dashboard
            </a>
        </div>
    </main>
</body>
</html>