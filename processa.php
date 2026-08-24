<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $valorCompra = $_POST["valorCompra"];
    $formaPagamento = $_POST["formaPagamento"];

    $desconto = 0;

    if ($formaPagamento == "deposito") {
        $desconto = $valorCompra * 0.10;
        $formaPagamentoTexto = "depósito";

    } elseif ($formaPagamento == "boleto") {
        $desconto = $valorCompra * 0.08;
        $formaPagamentoTexto = "boleto";

    } elseif ($formaPagamento == "cartaoCredito") {
        $desconto = 0;
        $formaPagamentoTexto = "cartão de crédito";

    } else {
        $formaPagamentoTexto = "forma de pagamento inválida";
    }

    $valorFinal = $valorCompra - $desconto;

    $valorCompra = number_format($valorCompra, 2, ',', '.');
    $desconto = number_format($desconto, 2, ',', '.');
    $valorFinal = number_format($valorFinal, 2, ',', '.');

}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Resultado da Compra</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Resultado da Compra</h1>

        <p>Olá, <?php echo $nome; ?>!</p>

        <p>Valor da compra: R$ <?php echo $valorCompra; ?></p>

        <p>Forma de pagamento: <?php echo $formaPagamentoTexto; ?></p>

        <p>Desconto: R$ <?php echo $desconto; ?></p>

        <p>Valor final: R$ <?php echo $valorFinal; ?></p>

        <a href="index.html">Voltar ao formulário</a>

    </div>

</body>

</html>

<!--
Comentário reflexivo:
Primeiro analisei o código recebido e identifiquei que os percentuais
de desconto do depósito e do boleto estavam trocados. Depois corrigi
os valores para 10% no depósito e 8% no boleto. Também acrescentei
o cálculo do valor final da compra, subtraindo o desconto do valor
original. Por fim, criei um formulário próprio para receber os dados
do cliente e testei as três formas de pagamento para verificar os
resultados.
-->