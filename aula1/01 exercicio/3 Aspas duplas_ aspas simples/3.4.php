<?php
//Desafio - Por que "$frutaS" dá aviso de variável indefinida, e "{$fruta}S" funciona?
/* 
Em PHP, isso acontece por causa da **ordem de interpretação** das strings com aspas duplas.

## `"$frutaS"` — não funciona como você espera

O PHP tenta interpretar a variável e **inclui o `S` como parte do nome da variável**. Ele lê `$frutaS` como uma variável chamada `$frutaS` (que não existe), gerando o aviso de variável indefinida.

Ou seja, o parser não sabe onde o nome da variável termina — ele assume que `S` faz parte do nome.

## `"{$fruta}S"` — funciona

As chaves `{}` **delimitam explicitamente** o nome da variável. O PHP interpreta `{$fruta}` como a variável `$fruta` e o `S` como texto literal logo depois.

## Alternativas que também funcionam

```php
$fruta = "maçã";

echo "$frutaS";      // ❌ variável $frutaS (indefinida)
echo "{$fruta}S";    // ✅ maçãS
echo "${fruta}S";    // ✅ maçãS (sintaxe antiga, depreciada no PHP 8.2+)
echo $fruta . "S";   // ✅ maçãS (concatenação)
```

## Regra prática

Sempre que uma variável dentro de string com aspas duplas for seguida por um caractere válido em nomes de variáveis (letras, números, `_`), use `{$var}` para evitar ambiguidade.
*/
?>