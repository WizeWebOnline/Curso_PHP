<?php
$nota1 = 7.5;
$nota2 = 8.0;
$nota3 = 6.5;

// Cálculo da média
$media = ($nota1 + $nota2 + $nota3) / 3;

echo "Nota 1: $nota1\n";
echo "Nota 2: $nota2\n";
echo "Nota 3: $nota3\n";
echo "Média: " . number_format($media, 2, ',', '.') . "\n";
?>