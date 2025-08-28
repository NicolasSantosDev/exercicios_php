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
      <h1 class="display-1">Exercício 6</h1>
      

        <h1 class="display-6">Verificação de Mês</h2>
         <div class="mb-3">
            <label for="numero1" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero1" name="numero1">
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Verificar">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form>  
<?php

if(isset($_GET["numero1"])){

    $mounth = $_GET["numero1"];


    switch ($mounth) {
        case 1:
            echo "<p>Janeiro<p>";
            break;

        case 2:
            echo "<p>Fevereiro<p>";
            break;

        case 3:
            echo "<p>Março<p>";
            break;

        case 4:
            echo "<p>Abril<p>";
            break;

        case 5:
            echo "<p>Maio<p>";
            break;

        case 6:
            echo "<p>Junho<p>";
            break;

        case 7:
            echo "<p>Julho<p>";
            break;

        case 8:
            echo "<p>Agosto<p>";
            break;

        case 9:
            echo "<p>Setembro<p>";
            break;

            
        case 10:
            echo "<p>Outubro<p>";
            break;

            
        case 11:
            echo "<p>Novembro<p>";
            break;

            
        case 12:
            echo "<p>Dezembro<p>";
            break;

        
        default:
            echo "<p>Não existe um mês com esse número<p>";
            break;
    }

}



?>


</body>
</html>


