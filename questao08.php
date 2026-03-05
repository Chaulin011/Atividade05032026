<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Questão 08</title>
</head>
<body>

<h2>Questão 08 - Números ímpares de 1 a 100</h2>

<?php
for($i = 1; $i <= 100; $i++){
    if($i % 2 != 0){
        echo $i . "<br>";
    }
}
?>

</body>
</html>
