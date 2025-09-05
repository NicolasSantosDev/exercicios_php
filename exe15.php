<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 15</title>
</head>
<body>
       <form>
      <h1 class="display-1">Exercício 15</h1>
      
         <div class="mb-3">
            <label for="massa_inicial" class="form-label">Massa Inicial: </label>
            <input type="number" class="form-control" id="massa_inicial" name="massa_inicial">
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Calcular">
        
         </div>
         
   </form> 

<?php
if(isset($_GET['massa_inicial'])) {
   $inicial = $_GET['massa_inicial'];
   $tempo = 0;

   while ($inicial > 0.10) {
       $inicial *= 0.50;
       $tempo++;
   }

echo "Quantida de tempo que precisa para chegar a 0.1 é de: " . $tempo . " minutos";
}

?>

<a href="./index.php" class="btn btn-primary">Voltar</a>
</body>
</html>