<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dadosBrutos = $_POST['numeros'];
    $arrayNumerico = [];

    //Adicionando o array e imprimindo conforme inserção
    echo "<h3>Valores impressos conforme a inserção:</h3>";
    foreach ($dadosBrutos as $indice => $valor) {
        $numeroConvertido = (float) $valor;
        $arrayNumerico[] = $numeroConvertido; // Adicionando ao Array

        echo "Posição $indice: Valor inserido foi <strong>$numeroConvertido</strong><br>";
    }

    echo "<hr>";

    // Imprimindo toda a estrutura 
    echo "<h3>Impressão de toda a estrutura</h3>";
    echo "<pre>";
    print_r($arrayNumerico);
    echo "</pre>";

    echo "<br><a href='formulario3.html'>Voltar ao formulário</a>";
} else {
    echo "<h2>Erro: Por favor, envie o formulário primeiro.</h2>";
}
?>