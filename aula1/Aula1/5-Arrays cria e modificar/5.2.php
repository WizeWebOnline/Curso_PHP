<?php
// Ex. 5.2 Crie o array associativo $aluno com as chaves nome, idade e curso. Depois:
// mude a idade
// adicione a chave email
// mostre todos os dados numa frase com aspas duplas e {}.

// 1) Array associativo (chave => valor)
$aluno = [
    "nome"  => "João Silva",
    "idade" => 20,
    "curso" => "Informática"
];

// 2) Mudar a idade
$aluno["idade"] = 21;

// 3) Adicionar a chave email
$aluno["email"] = "joao.silva@email.com";

// 4) Mostrar tudo numa frase com aspas duplas e interpolação {}
echo "O aluno {$aluno['nome']} tem {$aluno['idade']} anos, "
   . "está no curso de {$aluno['curso']} e o seu email é {$aluno['email']}." 
   . PHP_EOL;

   ?>