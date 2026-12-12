<?php
$preco = 200.00;
$descontoPercentual = 10;

// Cálculo do valor do desconto
$valorDesconto = $preco * ($descontoPercentual / 100);

// Cálculo do preço final
$precoFinal = $preco - $valorDesconto;

echo "Preço original: R$ " . number_format($preco, 2, ',', '.') . "\n";
echo "Desconto ($descontoPercentual%): R$ " . number_format($valorDesconto, 2, ',', '.') . "\n";
echo "Preço final: R$ " . number_format($precoFinal, 2, ',', '.') . "\n";
?>