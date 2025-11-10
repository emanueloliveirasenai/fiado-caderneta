<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

$mensagem = "";

// 1. Verifica se o ID foi recebido pela URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $produto_id = $_GET['id'];

    // 2. Preparação da Consulta SQL para DELETAR
    $sql = "DELETE FROM produtos WHERE id = ?";

    if ($stmt = $conn->prepare($sql)) {
        
        // Vincula o parâmetro: 'i' (Integer/Inteiro)
        $stmt->bind_param("i", $produto_id);

        // 3. Executa a exclusão
        if ($stmt->execute()) {
            // Sucesso: Redireciona com mensagem de sucesso
            $mensagem = "Sucesso: Produto excluído.";
            header("Location: gerenciar_produtos.php?status=exclusao_sucesso");
            exit();
        } else {
            // Erro na exclusão
            $mensagem = "Erro ao excluir produto: " . $stmt->error;
            header("Location: gerenciar_produtos.php?status=exclusao_erro&msg=" . urlencode($mensagem));
            exit();
        }

        $stmt->close();
    }
} else {
    // Se o ID não foi fornecido
    header("Location: gerenciar_produtos.php?status=erro_id");
    exit();
}
?>