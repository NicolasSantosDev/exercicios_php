<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <title>Exercício 19</title>
</head>
<body>

<h1 class="display-1"> Exercício 20 - Matriz Par e Ímpar</h1>

<?php
        $matriz = [];
        $matrizPares = [];
        $matrizImpares = [];
        for ($i = 0; $i < 5; $i++) {
            for ($j = 0; $j < 5; $j++) {
                $num = rand(1, 99);
                $matriz[$i][$j] = $num;
                $matrizPares[$i][$j] = ($num % 2 == 0) ? $num : '-';
                $matrizImpares[$i][$j] = ($num % 2 != 0) ? $num : '-';
            }
        }
        function imprimirMatriz($matriz, $titulo) {
            echo "<h2>" . $titulo . "</h2><table>";
            for ($i = 0; $i < 5; $i++) {
                echo "<tr>";
                for ($j = 0; $j < 5; $j++) {
                    echo "<td>" . $matriz[$i][$j] . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";
        }
        echo "<div class='result'>";
        imprimirMatriz($matriz, "Matriz Original");
        imprimirMatriz($matrizPares, "Matriz Apenas com Pares");
        imprimirMatriz($matrizImpares, "Matriz Apenas com Ímpares");
        echo "</div>";
        
?>


<a href="./index.php" class="btn btn-primary">Voltar</a>

</body>
</html>


