<?php
//Operadores de atribuição compostos

$numeros = [10, 20, 30];

// Some 5 ao primeiro elemento
$numeros[0] += 5;   // 10 + 5 = 15

// Dobre o segundo elemento
$numeros[1] *= 2;   // 20 * 2 = 40

// Soma dos três elementos
$soma = $numeros[0] + $numeros[1] + $numeros[2];

echo "Array após as operações:\n";
echo "numeros[0] = {$numeros[0]}\n";
echo "numeros[1] = {$numeros[1]}\n";
echo "numeros[2] = {$numeros[2]}\n";
echo "Soma dos três: $soma\n";
?>