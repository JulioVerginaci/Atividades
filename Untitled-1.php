<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Prática - Formulario com Tabela</title>
</head>
<body>
    <h1>Formulário de Compra</h1>
    <h2>Organização com Tabelas</h2>
    
 
    <form method="POST" action="processa-compra.php">
        <table>
            <tr>
                <td><label>Nome do Produto: </label></td>
                <td><input type="text" name="produto" placeholder="Ex: Feijão" required></td>
            </tr>
            <tr>
                <td><label>Valor (R$): </label></td>
                <td><input type="text" name="valor" placeholder="Ex: 8.50" required></td>
            </tr>
            <tr>
                <td><label>Quantidade: </label></td>
                <td><input type="text" name="quantidade" placeholder="Ex: 3" required></td>
            </tr>
        </table>
        <br>
        <button type="submit">Enviar</button>
        <button type="reset">Limpar</button>
    </form>
</body>
</html>