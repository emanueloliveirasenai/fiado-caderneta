<?php

    session_start();
    $erro = "";

    if($_SERVER["REQUEST_METHOD"] === 'POST'){

        $usuario = $_POST['usuario'] ?? '';
        $senha = $_POST['senha'] ?? '';

        $usuariotemp = "emanuel";
        $senhatemp = "senha1234";

        if(empty($usuario)){
            $erro = "O campo usuário é obrigatório.";
        } else if(empty($senha)){
            $erro = "O campo senha é obrigatório.";
        }else if($usuario == $usuariotemp && $senha == $senhatemp){
            $_SESSION['usuario_logado'] = $usuario;
            header("Location: dashboard.php");
        } else {
            $erro = "Usuário ou senha incorretos.";
        }

    }

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/estilo.css">
    <link rel="icon" type="image/png" href="imgs/pin.PNG">
    <script src="js/script.js"></script>
    <title>Login</title>
</head>
<body class="login-body">
    <form name="login" action="index.php" method="post" onsubmit="return validar()">
        <?php
        if(!empty($erro)){
            echo '<p class="erro">' . $erro . '</p>';
        }
        ?>
        <h2>Área de Login</h2>

        <label for="usuario">Usuário</label>
        <input type="text" id="usuario" name="usuario"  placeholder="Insira seu nome de usuário" autocomplete="username">

        <label for="senha">Senha</label>
        <input type="password" id="senha" name="senha"  placeholder="Insira sua senha" autocomplete="current-password">

        <button type="submit">Entrar</button>

    </form>
</body>
</html>