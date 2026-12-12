<?php 
//Aspas duplas "" × aspas simples ''

//Ex. 3.1 Com $cidade = "Recife";, rode e anote o que cada linha mostra:
//    echo "Eu moro em $cidade\n";
//    echo 'Eu moro em $cidade\n';
//    echo "Eu moro em {$cidade}!\n";
//    echo 'Eu moro em ' . $cidade . "\n";


$cidade = "recife";

    echo "Eu moro em $cidade\n"; //mostra o conteudo da variavel
    echo 'Eu moro em $cidade\n'; //mostra o texto literal
    echo "Eu moro em {$cidade}!\n";
    echo 'Eu moro em ' . $cidade . "\n"; //concatenação

//Pergunta: por que a segunda linha mostra $cidade e \n literalmente?
//R: Por causa das aspas simples
//**Regra de ouro:** Use aspas simples `''` sempre que puder — só use aspas duplas `""` quando precisar colocar uma variável dentro do texto! ✅


?>