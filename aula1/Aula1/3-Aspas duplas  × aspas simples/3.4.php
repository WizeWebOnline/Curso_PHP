<?php
//Ex. 3.4 (desafio) Por que "$frutaS" dá aviso de variável indefinida, e "{$fruta}S" funciona?

$fruta = "maçã";

// ❌ Gera aviso: variável $frutaS indefinida
echo "$frutaS" . PHP_EOL;

// ✅ Funciona: imprime "maçãS"
echo "{$fruta}S" . PHP_EOL;
?>