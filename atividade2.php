<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coleta dos dados
    $nomeProduto = $_POST['produto'];
    $valorOriginal = $_POST['valor'];
    $quantidadeOriginal = $_POST['quantidade'];

    //Conversão
    $valorConvertido = (float) $valorOriginal;
    $quantidadeConvertida = (int) $quantidadeOriginal;

    // Cálculo
    $gastoTotal = $valorConvertido * $quantidadeConvertida;

    echo "<h2>Resumo da Compra</h2>";
    echo "Produto: <strong>$nomeProduto</strong> <br>";
    echo "Valor unitário: R$ " . number_format($valorConvertido, 2, '.', '') . "<br>";
    echo "Quantidade: $quantidadeConvertida <br>";
    echo "<hr>";
    echo "<h3>Valor Total do Gasto: R$ " . number_format($gastoTotal, 2, '.', '') . "</h3>";
    
    echo "<br><a href='formulario2.html'>Voltar</a>";
} else {
    echo "<h2>Erro: Por favor, preencha o formulário primeiro.</h2>";
}
?>