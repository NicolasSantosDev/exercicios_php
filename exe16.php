<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 16</title>
</head>
<body>

<h1 class="display-1"> Exercício 16 - Par e Ímpar</h1>

<?php

$num = array(rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50), rand(0,50));


for ($i=0; $i < 15; $i++) { 
    if($num[$i] % 2 == 0) {
        echo "Numero Par: " . $num[$i] . "<br> <br>";
    } else {
        echo "Numero Impar: " . $num[$i] . "<br> <br>";
    }
}


?>


<a href="./index.php" class="btn btn-primary">Voltar</a>

</body>
</html>


