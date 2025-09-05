<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 19</title>
</head>
<body>

<h1 class="display-1"> Exercício 19 - Matriz</h1>

<?php
 $matriz = [];
 for ($i = 0; $i < 5; $i++) {
     for ($j = 0; $j < 5; $j++) {
         $matriz[$i][$j] = rand(1, 99);
     }
 }
 echo "<h2>Matriz 5x5</h2><table>";
 for ($i = 0; $i < 5; $i++) {
     echo "<tr>";
     for ($j = 0; $j < 5; $j++) {
         echo "<td>" . $matriz[$i][$j] . "</td>";
     }
     echo "</tr>";
 }
 echo "</table>";
 echo "<div><h2>Elementos da Diagonal Principal:</h2><p>";
 $diagonal = [];
 for ($i = 0; $i < 5; $i++) {
     $diagonal[] = $matriz[$i][$i];
 }
 echo implode(", ", $diagonal);
 echo "</p></div>";
?>


<a href="./index.php" class="btn btn-primary">Voltar</a>

</body>
</html>


