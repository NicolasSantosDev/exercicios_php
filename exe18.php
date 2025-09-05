<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 18</title>
</head>
<body>

<h1 class="display-1"> Exercicio 18 - Números Não Comuns</h1>

<?php
$vetor1 = array(rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40));
$vetor2 = array(rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40), rand(1, 40));

for ($i=0; $i < 10; $i++) { 
    echo $vetor1[$i] . ", ";
} 

echo '<br>';

for ($i=0; $i < 10; $i++) { 
    echo $vetor2[$i] . ", ";
}

echo '<br> <br>';

$naocomum = [];

foreach ($vetor1 as $value) {
    if (!in_array($value, $vetor2)) {
        $naocomum[] = $value;
    }
}

foreach ($vetor2 as $value) {
    if (!in_array($value, $vetor1) && !in_array($value, $naocomum)) {
        $naocomum[] = $value;
    }
}

echo 'Numeros não comuns: ' . implode(', ', $naocomum) . "<br>";


?>


<a href="./index.php" class="btn btn-primary">Voltar</a>

</body>
</html>


