<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="pais.css">
</head>
<body>
   <div class="space">
<form class="cadastro-box" action="resultpais.php" method="POST">
        <h2>Cadastrar</h2>

        <input type="text" name="país" placeholder="Nome do país" required>
        <input type="text" name="cap" placeholder="Capital/país" required>
        <input type="text" name="bandeira" placeholder="adicione o link da bandeira" required>
        <input type="text" name="nome" placeholder="Seu nome" required>

        <div class="btn">
            <a href="resultpais.php"><button type="submit">Cadastrar</button></a>
        </div>
        </div> 

    </form>
</body>
</html>