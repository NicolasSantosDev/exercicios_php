<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 12</title>
</head>
<body>
       <form>
      <h1 class="display-1">Exercício 12</h1>
      
         <div class="mb-3">
            <label for="palavra" class="form-label">Digite uma palavra</label>
            <input type="text" class="form-control" id="palavra" name="palavra">
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Enviar">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form> 

<?php

if (isset($_GET['palavra'])) {
   $word = $_GET['palavra'];


   for ($i=0; $i < 6; $i++) { 
       echo str_repeat($word, $i) . "<br>";
   }
}


?>


</body>
</html>