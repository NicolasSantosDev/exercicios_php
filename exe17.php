<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 17</title>
</head>
<body>

<h1 class="display-1"> Exercício 17 - Lista Ordenada</h1>

<?php
$num = array(rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100),
rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100),
rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100), 
rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100), rand(0, 100), );




$maior = max($num);
$menor = min($num);

$porcentagem = 0;

for ($i=0; $i < 20; $i++) { 
echo $num[$i] . "  ";
}


for ($i=0; $i < 20; $i++) { 
if($num[$i] % 2 == 0) {
$porcentagem++;
}
}


$average = array_sum($num) / 20;

echo "<br> <br> Maior numero: " . $maior . "<br>";
echo "Menor numero: " . $menor . "<br> <br>";
echo $porcentagem / 20 * 100 . "% são pares <br> <br>";
echo "Media: " . $average . "<br>";



?>


<a href="./index.php" class="btn btn-primary">Voltar</a>

</body>
</html>


