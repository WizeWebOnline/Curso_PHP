<?php 
//interpolação de arrays em strings com chaves {}
//Ex. 3.2 Com $usuario = ['nome' => 'Ana', 'idade' => 22];, mostre Ana tem 22 anos usando aspas duplas com {}.


$usuario = ['nome' => 'Ana', 'idade' => 22];

echo "{$usuario['nome']} tem {$usuario['idade']} anos";


?>