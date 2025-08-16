<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Documento</title>
    <meta charset="UTF-8">
    <link rel = "stylesheet" href="_css/estilo.css">
    <title> Testando PhP</title>
</head>
<style>
    h1{
        color: blueviolet;
    }
</style>
<body>
<div>
    <h1>Testando PhP</h1>
    <?php
    $n1 = $_GET["x"];
    $n2 = $_GET["y"];
    echo "<h2> Valores recebidas: $n1 e $n2 </h2>";
    echo "O valor absoluto de ". $n2. " é ". abs($n2);
    echo "<br>A potência dos valores recebidas: ". pow($n1, $n2);
    echo "<br> $n1<sup>$n2 </sup> é ". pow($n1, $n2);
    echo "<br> A raiz quadrada de $n2 é ". sqrt($n2);
    echo "<br> O valor de $n2 arredondado é ". round($n2);
    echo "<br> O valor de $n2 arredondado é (ceil) ". ceil($n2);
    echo "<br> O valor de $n2 arredondado é (floor) ". floor($n2);
    echo "<br> A parte inteira de $n1 é ". intval($n1);
    echo "<br> O valor de $n2 em moeda é R$". number_format($n2,2,",",".");
    ?>
</div>
</body>

