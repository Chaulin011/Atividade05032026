<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Questão 07</title>
</head>
<body>

<h2>Questão 07 - Fatorial</h2>

<?php
$numero = 5;
$fatorial = 1;

for($i = 1; $i <= $numero; $i++){
    $fatorial *= $i;
}

echo "O fatorial de $numero é: $fatorial";
?>

</body>
</html>
