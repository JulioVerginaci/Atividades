
<?php

$valorFloat = 2.34;
$valorString = "Hello World";


echo "<h2>Teste de verificação - Float</h2>";
echo "Valor a ser verificado: $valorFloat <br>";
echo "Tipo identificado pelo gettype(): " . gettype($valorFloat) . "<br>";
echo "<br>";

echo "<h3>Resultado da Verificação</h3>";
if (is_float($valorFloat)) {
    echo "É um Float. <br>";
} else {
    echo "Não é um Float. <br>";
}

if (is_string($valorFloat)) {
    echo "É uma String. <br>";
} else {
    echo "Não é uma String. <br>";
}

echo "<hr>";

//string
echo "<h2>Teste de verificação - String</h2>";
echo "Valor a ser verificado: $valorString <br>";
echo "Tipo identificado pelo gettype(): " . gettype($valorString) . "<br>";
echo "<br>";

echo "<h3>Resultado da Verificação</h3>";
if (is_string($valorString)) {
    echo "É uma String. <br>";
} else {
    echo "Não é uma String. <br>";
}

if (is_float($valorString)) {
    echo "É um Float. <br>";
} else {
    echo "Não é um Float. <br>";
}
?>
