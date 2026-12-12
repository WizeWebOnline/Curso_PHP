<?php
// Arrays: criar e modificar

// Ex. 5.1 — Crie o array indexado $frutas, adicione "manga", troque índice 1 por "pera" e mostre cada fruta.

// 1. Cria o array
$frutas = ["maçã", "banana", "uva"];

// 2. Adiciona "manga" no final
$frutas[] = "manga";

// 3. Troca o índice 1 por "pera"
$frutas[1] = "pera";

// 4. Mostra cada fruta — do índice 0 ao 3
echo $frutas[0] . PHP_EOL;
echo $frutas[1] . PHP_EOL;
echo $frutas[2] . PHP_EOL;
echo $frutas[3] . PHP_EOL;

?>