<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="resultpais.css">
</head>
<body>
    <div class="container">
      <?php
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $Pais = $_POST['país'];
    $Cap = $_POST['cap'];
    $Bandeira = $_POST['bandeira'];
    $Nome = $_POST['nome'];

   echo "<h1>cadastro realizado</h1>";
   echo "<h1>resultado do cadastro</h1>";
   echo "<h2> Nome do usuario: $Nome <h2>";
   echo "<h2>país/cidade: $Pais <h2>";
   echo "<img src='$Bandeira' alt='$Pais'>";
   echo"<h2>Capital: $Cap<h2>";

}
?>  
   </div>
    
</body>
</html>

