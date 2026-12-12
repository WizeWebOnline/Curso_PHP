<?php
//Array associativo

// 1. Criando o array associativo
$aluno = [
    "nome"  => "João Silva",
    "idade" => 20,
    "curso" => "Análise e Desenvolvimento de Sistemas"
];

// 2. Mudando a idade
$aluno["idade"] = 21;

// 3. Adicionando a chave email
$aluno["email"] = "joao.silva@email.com";

// 4. Mostrando tudo numa frase com aspas duplas e {}
echo "O aluno {$aluno['nome']} tem {$aluno['idade']} anos, cursa {$aluno['curso']} e seu e-mail é {$aluno['email']}.\n";
?>