<?php
$recebeValor = readline("Digite um preco: ");
$recebeValor = str_replace(",", ".", $recebeValor);
if(is_numeric($recebeValor)){
    $recebeValor = (float)$recebeValor;
    echo"preco: $recebeValor";
}else{
    echo"entrada inválida."
}