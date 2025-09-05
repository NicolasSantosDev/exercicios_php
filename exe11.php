<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 11</title>
</head>
<body>
       <form>
      <h1 class="display-1">Exercício 11</h1>
      
         <div class="mb-3">
            <label for="numero" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero" name="numero">
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Calcular">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form> 

<?php

if(isset($_GET['numero'])) {
   $numero = $_GET['numero'];

   for ($i=1; $i <= 10; $i++) { 
       echo "<p> $numero x $i = " . $numero * $i . "<br> <p>";
   }
}



?>


</body>
</html>