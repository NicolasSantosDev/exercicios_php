<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 7</title>
</head>
<body>
   <form>
      <h1 class="display-1">Exercício 7</h1>
      
         <div class="mb-3">
            <label for="numero1" class="form-label">Digite o nome do livro</label>
            <input type="text" class="form-control" id="livro" name="livro">
         </div>
     
         <div class="mb-3">
            <select name="usuario" id="usuario" class="form-select">
                <option selected> Selecione o tipo de usuário</option>
                <option value="Masculino">Aluno</option>
                <option value="Feminino">Professor</option>
            </select>
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Recibo">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form>  
<?php

if(isset($_GET["livro"]) && isset($_GET["usuario"])){

   $livro = $_GET["livro"];
   $usuario = $_GET["usuario"];

   // switch ($usuario) {
   //    case "Aluno":
   //       echo "<p>Olá Aluno, você tem 3 dias para fazer a devolução do livro $livro, boa leitura! <p>";
   //       break;

   //    case "Professor":
   //       echo "<p>Olá Professor, você tem 10 dias para fazer a devolução do livro $livro, boa leitura! <p>";
   //       break;
      
   //    default:
         
   //       break;
   // }

   if ($usuario == "Aluno"){
      echo "<p>Olá Aluno, você tem 3 dias para fazer a devolução do livro $livro, boa leitura! <p>";
   }elseif($usuario == "Professor"){
      echo "<p>Olá Professor, você tem 3 dias para fazer a devolução do livro $livro, boa leitura! <p>";
   }

      


}



?>


</body>
</html>


