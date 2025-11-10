<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

// 1. LÓGICA PARA CALCULAR O VALOR TOTAL EM ABERTO
$sql_total = "SELECT COALESCE(SUM(valor), 0.00) AS total_em_aberto FROM transacoes";
$resultado_total = $conn->query($sql_total);

$valor_total_em_aberto = 0; 
if ($resultado_total) {
    $linha_total = $resultado_total->fetch_assoc();
    $valor_total_em_aberto = $linha_total['total_em_aberto'];
}
$valor_formatado = number_format($valor_total_em_aberto, 2, ',', '.');


// 2. LÓGICA PARA BUSCAR MAIORES DEVEDORES (Com saldo individual)
$sql_devedores = "
    SELECT 
        c.id, 
        c.nome, 
        c.telefone,
        COALESCE(SUM(t.valor), 0.00) AS saldo_atual
    FROM clientes c
    LEFT JOIN transacoes t ON c.id = t.cliente_id
    GROUP BY c.id, c.nome, c.telefone
    HAVING saldo_atual > 0 
    ORDER BY saldo_atual DESC
";

$resultado_devedores = $conn->query($sql_devedores);
$maiores_devedores = [];

if ($resultado_devedores) {
    while($row = $resultado_devedores->fetch_assoc()) {
        $maiores_devedores[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <title>Dashboard</title>
        <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="css/estilo.css">
    </head>
    <body>
    <nav>
        <ul>
            <li><a href="cadastrar_cliente.php">Cadastrar Clientes</a></li>
            <li><a href="cadastrar_produto.php">Cadastrar Produtos</a></li>
            <li><a href="gerenciar_clientes.php">Gerenciar Clientes</a></li>
            <li><a href="gerenciar_produtos.php">Gerenciar Produtos</a></li>
        </ul>
    </nav>

        <main>
            <div class="dashboard-conteudo">
                
                <div class="titulo">
                    <img src="imgs/logo.png">
                    <h2>Valor total em aberto</h2>
                    <p>R$ <?php echo $valor_formatado; ?></p>
                </div>
                
                <div class="botoes-acao">
                    <a href="registrar_venda.php" class="botao-principal">
                        Lançar Nova Venda
                    </a>
                    <a href="registrar_pagamento.php" class="botao-secundario">
                        Registrar Pagamento
                    </a>
                </div>
                
                <div class="lista-clientes">
                    <h3>Maiores Devedores</h3>
                    <ul>
                        <?php if (count($maiores_devedores) > 0): ?>
                            <?php foreach ($maiores_devedores as $devedor): ?>
                                <li>
                                    <a href="detalhe_cliente.php?id=<?php echo $devedor['id']; ?>">
                                        <?php echo htmlspecialchars($devedor['nome']); ?>
                                    </a>
                                    <span>R$ <?php echo number_format($devedor['saldo_atual'], 2, ',', '.'); ?></span>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li>Parabéns! Nenhum cliente possui débito em aberto.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div> </main>
    </body>
</html>