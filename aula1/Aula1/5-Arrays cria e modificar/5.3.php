<?php
// Ex. 5.3 Crie uma matriz $turma com 2 alunos
// (cada um é um array associativo com nome e nota).
// Mostre o nome do segundo aluno e a média das duas notas.

// 1) Criando a matriz $turma com 2 alunos
$turma = [
    ["nome" => "Ana",   "nota" => 8.5],
    ["nome" => "Bruno", "nota" => 6.0]
];

// 2) Mostrar o nome do SEGUNDO aluno (índice 1)
echo "Nome do segundo aluno: " . $turma[1]["nome"] . PHP_EOL;

// 3) Calcular a média das duas notas
$media = ($turma[0]["nota"] + $turma[1]["nota"]) / 2;

// 4) Mostrar a média
echo "Média das notas: " . $media . PHP_EOL;

?>