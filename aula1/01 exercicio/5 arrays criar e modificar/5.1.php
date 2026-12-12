<?php
//Manipulando array indexado

// 1. Criando o array
$frutas = ["maçã", "banana", "uva"];

// 2. Adicionando "manga" no final
$frutas[] = "manga";

// 3. Trocando a fruta do índice 1 por "pera"
$frutas[1] = "pera";

// 4. Mostrando cada fruta
echo $frutas[0] . "\n";
echo $frutas[1] . "\n";
echo $frutas[2] . "\n";
echo $frutas[3] . "\n";
?>