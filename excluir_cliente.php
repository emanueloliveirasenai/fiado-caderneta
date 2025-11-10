<?php
session_start();
include_once "conexao.php"; 

if (!isset($_SESSION['usuario_logado'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $cliente_id = $_GET['id'];
    $sucesso = false;

    $conn->begin_transaction();

    try {
        // Exclui as transações
        $sql_transacoes = "DELETE FROM transacoes WHERE cliente_id = ?";
        if ($stmt_transacoes = $conn->prepare($sql_transacoes)) {
            $stmt_transacoes->bind_param("i", $cliente_id);
            $stmt_transacoes->execute();
            $stmt_transacoes->close();
        } else {
            throw new Exception("Erro de preparação SQL (Transações).");
        }

        // Exclui o cliente
        $sql_cliente = "DELETE FROM clientes WHERE id = ?";
        if ($stmt_cliente = $conn->prepare($sql_cliente)) {
            $stmt_cliente->bind_param("i", $cliente_id);
            $stmt_cliente->execute();
            
            if ($stmt_cliente->affected_rows > 0) {
                $sucesso = true;
            }
            $stmt_cliente->close();
        } else {
            throw new Exception("Erro de preparação SQL (Cliente).");
        }

        $conn->commit();

    } catch (Exception $e) {
        $conn->rollback();
        // Não precisamos de mensagem aqui, apenas garantimos o rollback
    }

    $status = $sucesso ? 'exclusao_sucesso' : 'exclusao_erro';
    header("Location: gerenciar_clientes.php?status=$status");
    exit();

} else {
    header("Location: gerenciar_clientes.php?status=erro_id");
    exit();
}
?>