<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 3</title>
</head>
<body>
       <form>
      <h1 class="display-1">Exercício 3</h1>
      
         <div class="mb-3">
            <label for="nome" class="form-label">Digite seu nome</label>
            <input type="text" class="form-control" id="nome" name="nome">
         </div>

         <div class="mb-3">
            <select name="sexo" id="sexo" class="form-select">
                <option selected> Escolha seu sexo</option>
                <option value="Masculino">Masculino</option>
                <option value="Feminino">Feminino</option>
            </select>
         </div>

         <div class="mb-3">
            <label for="idade" class="form-label">Digite sua idade</label>
            <input type="number" class="form-control" id="idade" name="idade">
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Validar">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form> 

<?php

if (isset($_GET["nome"]) && isset($_GET["sexo"]) && isset($_GET["idade"])){

    $nome = $_GET["nome"];
    $sexo = $_GET["sexo"];
    $idade = $_GET["idade"];
   

    if($sexo == "Feminino" && $idade < 25){
        echo "$nome, ACEITA";
    }else{
        echo "$nome, NÃO ACEITA";
    }
    
}



?>


</body>
</html>