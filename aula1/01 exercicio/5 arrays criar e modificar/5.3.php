<?php
//Matriz de alunos

// Matriz: array de arrays associativos
$turma = [
    ["nome" => "Ana",    "nota" => 8.5],
    ["nome" => "Carlos", "nota" => 7.0]
];

// Nome do segundo aluno (índice 1)
echo "Segundo aluno: {$turma[1]['nome']}\n";

// Média das duas notas
$media = ($turma[0]["nota"] + $turma[1]["nota"]) / 2;
echo "Média das notas: " . number_format($media, 2, ',', '.') . "\n";
?>