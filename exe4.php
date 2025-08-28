<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Document</title>
</head>
<body>
   <form>
      <h1 class="display-1">Exercício 4</h1>
      
         <div class="mb-3">
            <label for="numero1" class="form-label">Digite o primeiro número</label>
            <input type="number" class="form-control" id="numero1" name="numero1">
         </div>
     
         <div class="mb-3">
            <label for="numero2" class="form-label">Digite o segundo número</label>
            <input type="number" class="form-control" id="numero2" name="numero2">
         </div>

          <div class="mb-3">
            <label for="numero2" class="form-label">Digite o terceiro número</label>
            <input type="number" class="form-control" id="numero3" name="numero3">
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Calcular">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form>  
<?php

if(isset($_GET["numero1"]) && isset($_GET["numero2"]) && isset($_GET["numero3"])){

   $numbers = array($_GET['numero1'], $_GET["numero2"], $_GET["numero2"]);
   sort($numbers, SORT_NATURAL  | SORT_FLAG_CASE);
      foreach ($numbers as $key => $val) {
         echo "numeros[" . $key. "] = ". $val . "\n";
      
      }
}



?>


</body>
</html>


