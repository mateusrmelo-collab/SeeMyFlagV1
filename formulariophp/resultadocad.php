<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link rel="stylesheet" href="cadr.css">
<body>
      <?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $Nome = $_POST['nome'];
    $Email = $_POST['email'];
    $Senha = $_POST['senha'];

   echo "<h1>cadastro realizado</h1>";
   echo "<h1>resultado do cadastro</h1>";
   echo "<h2> Nome do usuario: $Nome <br><h2>";
   echo "<h2>Email: $Email <br><h2>";
   echo "<h2>Sua senha: $Senha <br><h2>";

}
?>  
   
    
</body>
</html>

