<?php
//Troque os valores de $a = "maçã" e $b = "banana" usando uma variável auxiliar $aux. Depois faça a troca sem auxiliar: [$a, $b] = [$b, $a];



$a = "maçã";
$b = "banana";

// 1) Troca usando variável auxiliar
$aux = $a;   // guarda "maçã"
$a   = $b;   // $a recebe "banana"
$b   = $aux; // $b recebe "maçã"

echo "Com auxiliar: a = $a, b = $b\n";

// 2) Troca sem auxiliar (desestruturação de array)
[$a, $b] = [$b, $a];

echo "Sem auxiliar: a = $a, b = $b\n";

?>