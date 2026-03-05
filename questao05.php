<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Questão 05</title>
</head>
<body>

<h2>Questão 05 - Maior número</h2>

<?php
$num1 = 10;
$num2 = 25;
$num3 = 18;

$maior = $num1;

if($num2 > $maior){
    $maior = $num2;
}

if($num3 > $maior){
    $maior = $num3;
}

echo "O maior número é: $maior";
?>

</body>
</html>
