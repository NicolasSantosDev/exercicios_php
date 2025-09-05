<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 10</title>
</head>
<body>
       <form>
      <h1 class="display-1">Exercício 10</h1>
      
         <div class="mb-3">
            <label for="numero1" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero1" name="numero1">
         </div>

         <div class="mb-3">
            <label for="numero2" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero2" name="numero2">
         </div>

         <div class="mb-3">
            <label for="numero3" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero3" name="numero3">
         </div>

         <div class="mb-3">
            <label for="numero4" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero4" name="numero4">
         </div>

         <div class="mb-3">
            <label for="numero5" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero5" name="numero5">
         </div>

         <div class="mb-3">
            <label for="numero6" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero6" name="numero6">
         </div>

         <div class="mb-3">
            <label for="numero7" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero7" name="numero7">
         </div>

         <div class="mb-3">
            <label for="numero8" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero8" name="numero8">
         </div>

         <div class="mb-3">
            <label for="numero9" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero9" name="numero9">
         </div>

         <div class="mb-3">
            <label for="numero10" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero10" name="numero10">
         </div>

         <div class="mb-3">
            <label for="numero11" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero11" name="numero11">
         </div>

         <div class="mb-3">
            <label for="numero12" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero12" name="numero12">
         </div>

         <div class="mb-3">
            <label for="numero13" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero13" name="numero13">
         </div>

         <div class="mb-3">
            <label for="numero14" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero14" name="numero14">
         </div>

         <div class="mb-3">
            <label for="numero15" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero15" name="numero15">
         </div>

         <div class="mb-3">
            <label for="numero16" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero16" name="numero16">
         </div>

         <div class="mb-3">
            <label for="numero17" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero17" name="numero17">
         </div>

         <div class="mb-3">
            <label for="numero18" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero18" name="numero18">
         </div>

         <div class="mb-3">
            <label for="numero19" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero19" name="numero19">
         </div>

         <div class="mb-3">
            <label for="numero19" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero19" name="numero19">
         </div>

         <div class="mb-3">
            <label for="numero20" class="form-label">Digite um número</label>
            <input type="number" class="form-control" id="numero20" name="numero20">
         </div>

         <div class="mb-3">
         <input type="submit" class=" btn btn-primary" value="Calcular">
         <a href="./index.php" class="btn btn-primary">Voltar</a>
         </div>
         
   </form> 

<?php
if (isset($_GET['numero1']) && isset($_GET['numero2']) && isset($_GET['numero3']) && isset($_GET['numero4']) && isset($_GET['numero5']) && isset($_GET['numero6']) && isset($_GET['numero7']) && isset($_GET['numero8']) && isset($_GET['numero9']) && isset($_GET['numero10']) && isset($_GET['numero11']) && isset($_GET['numero12']) && isset($_GET['numero13']) && isset($_GET['numero14']) && isset($_GET['numero15']) && isset($_GET['numero16']) && isset($_GET['numero17']) && isset($_GET['numero18']) && isset($_GET['numero19']) && isset($_GET['numero20'])) {
   $num = array(
   $_GET['numero1'], 
   $_GET['numero2'],
   $_GET['numero3'],
   $_GET['numero4'],
   $_GET['numero5'],
   $_GET['numero6'],
   $_GET['numero7'],
   $_GET['numero8'],
   $_GET['numero9'],
   $_GET['numero10'],
   $_GET['numero11'],
   $_GET['numero12'],
   $_GET['numero13'],
   $_GET['numero14'],
   $_GET['numero15'],
   $_GET['numero16'],
   $_GET['numero17'],
   $_GET['numero18'],
   $_GET['numero19'],
   $_GET['numero20'],
);

$positivos = 0;
$value = 0;
$negativos = 0;

for ($i=0; $i < 20; $i++) { 
    $value = $num[$i];
    if($num[$i] >= 0) {
            $positivos += $value;
        } else {
            $negativos++;
        }
    }
echo "<p>Soma dos Positivos: $positivos" . "<br> <br> <p>"; 
echo " <p>Quantidade de Negativos: $negativos <p>";
}


?>


</body>
</html>