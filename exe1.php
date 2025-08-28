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
      <h1 class="display-1">Exercício 1</h1>
      
         <div class="mb-3">
            <label for="numero1" class="form-label">Digite o primeiro número</label>
            <input type="number" class="form-control" id="numero1" name="numero1">
         </div>
     
         <div class="mb-3">
            <label for="numero2" class="form-label">Digite o primeiro segundo número</label>
            <input type="number" class="form-control" id="numero2" name="numero2">
         </div>
         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Calcular">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form>  
<?php

if(isset($_GET["numero1"]) && isset($_GET["numero2"])){

   $n1  = $_GET["numero1"];
   $n2  = $_GET["numero2"];
   $result = $n1 + $n2;

   if($result > 20){
      echo "$result + 8 =", $result + 8;
   }elseif($result < 20) {
      echo "$result - 5 =", $result - 5;
   }
}



?>


</body>
</html>


