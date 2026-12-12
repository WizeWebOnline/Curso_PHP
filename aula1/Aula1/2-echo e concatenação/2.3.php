<?php 
//Ex. 2.3 Use echo com vários argumentos separados por vírgula (echo $a, " ", $b;) e compare com a concatenação (echo $a . " " . $b;).


$a = "Olá";
$b = "mundo!";

echo "Usando VÍRGULA:\n";

echo $a, " ", $b;  
// ↑ Manda 3 coisas separadas: $a → espaço → $b


echo "Usando PONTO:\n";

echo $a . " " . $b;
// ↑ Junta tudo primeiro: "Olá" + " " + "mundo!" = "Olá mundo!" → DEPOIS mostra
?>


