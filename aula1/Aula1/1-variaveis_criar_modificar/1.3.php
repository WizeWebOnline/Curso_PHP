<?php
//Ex. 1.3 Troque os valores de $a = "maçã" e $b = "banana"
// usando uma variável auxiliar $aux.
// Depois faça a troca sem auxiliar: [$a, $b] = [$b, $a];

$a = "maçã";
$b = "banana";

// ============================================
// 1ª PARTE — TROCA COM AUXILIAR
// ============================================
echo "=== Troca com auxiliar ===\n";

echo "Antes da troca com aux:\n";
echo "a = " . $a . "\n";
echo "b = " . $b . "\n";

$aux = $a;   // guarda "maçã"
$a   = $b;   // $a vira "banana"
$b   = $aux; // $b vira "maçã"

echo "Depois da troca com aux:\n";
echo "a = " . $a . "\n";
echo "b = " . $b . "\n";

// ============================================
// 2ª PARTE — TROCA SEM AUXILIAR
// ============================================
echo "\n=== Troca sem auxiliar ===\n";

echo "Antes da troca sem aux:\n";
echo "a = " . $a . "\n";
echo "b = " . $b . "\n";

[$a, $b] = [$b, $a];

echo "Depois da troca sem aux:\n";
echo "a = " . $a . "\n";
echo "b = " . $b . "\n";
?>