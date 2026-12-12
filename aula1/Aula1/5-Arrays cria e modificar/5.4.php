<?php
// Ex. 5.4 Crie $numeros = [10, 20, 30].
// Some 5 ao primeiro com +=,
// dobre o segundo com *= e mostre a soma dos três.

// Ex. 5.4 - Trabalhando com arrays e operadores de atribuição

// 1) Criamos o array com os três números
$numeros = [10, 20, 30];

// 2) Somamos 5 ao primeiro elemento (índice 0) usando +=
$numeros[0] += 5;   // 10 + 5 = 15

// 3) Dobramos o segundo elemento (índice 1) usando *=
$numeros[1] *= 2;   // 20 * 2 = 40

// 4) O terceiro elemento (índice 2) continua 30

// 5) Mostramos o array atualizado (opcional)
echo "Array atualizado: ";
print_r($numeros);
echo PHP_EOL;

// 6) Somamos os três elementos
$soma = $numeros[0] + $numeros[1] + $numeros[2];

// 7) Mostramos o resultado final
echo "A soma dos três é: " . $soma . PHP_EOL;
// Resultado: 15 + 40 + 30 = 85

?>