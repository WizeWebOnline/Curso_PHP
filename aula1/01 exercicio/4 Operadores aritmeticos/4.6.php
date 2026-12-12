<?php
echo "=== Pós-incremento ($i++) ===\n";
$i = 5;
echo "Valor inicial: $i\n";
echo "Retorno de \$i++: " . ($i++) . "\n"; // usa 5, depois incrementa
echo "Valor após: $i\n\n";

echo "=== Pré-incremento (++$i) ===\n";
$i = 5;
echo "Valor inicial: $i\n";
echo "Retorno de ++\$i: " . (++$i) . "\n"; // incrementa, depois usa 6
echo "Valor após: $i\n";
?>