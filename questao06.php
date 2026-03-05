<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Questão 06</title>
</head>
<body>

<h2>Questão 06 - Ordem Decrescente</h2>

<?php
$n1 = 10;
$n2 = 30;
$n3 = 20;

$numeros = [$n1, $n2, $n3];

rsort($numeros);

foreach($numeros as $valor){
    echo $valor . "<br>";
}
?>

</body>
</html>
