<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
    <link rel="stylesheet" href="cadastro.css">
</head>
<body>
    <form class="cadastro-box" action="resultadocad.php" method="POST">
        <h2>Criar Conta</h2>

        <input type="text" name="nome" placeholder="Nome" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="senha" id="senha" placeholder="Senha" required>
        <input type="password" name="confirmar_senha" id="confirmar" placeholder="Confirmar senha" required>

        <div class="check">
            <input type="checkbox" id="mostrarSenha">
            <label for="mostrarSenha">Mostrar senha</label>
        </div>

        <div class="check">
            <input type="checkbox" name="termos" required>
            <label>Aceito os termos e condições</label>
        </div>

        <button type="submit">Cadastrar</button>

        <p>Já tem conta? <a href="login.php">Entrar</a></p>
    </form>