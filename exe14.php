<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 14</title>
</head>
<body>
   <form>
      <h1 class="display-1">Exercício 14 - Chico e Juca</h1>     
         <div class="mb-3">
           <h1 class="m-3 mb-3 display-6">Chico tem 1,50 Metros e cresce 2cm por ano</h1>
           <h1 class="m-3 mb-3 display-6">Juca tem 1,10 Metros e cresce 3 cm por ano</h1>
         </div>

         <div class="m-3 mb-3">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form>  
<?php

$chico = 1.50;
$juca = 1.10;
$crescimento_juca = 0.03;
$crescimento_chico = 0.02;
$ano = 0;

while ($juca < $chico) {
    $juca += $crescimento_juca;
    $chico += $crescimento_chico;
    $ano++;
}

echo "<p>Quantidade de Anos para Juca chegar na altura Chico: <p>" . $ano;
    



?>


</body>
</html>


