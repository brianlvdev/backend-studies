<?php
require_once __DIR__ . '/usuarios.php';
// pega as entradas do usuario e coloca nas variaveis;
$entradaNome = "brian vianna";
$entradaEmail ="brian@gmai.com"; 
$entradaIdade = 21;
try {
    criarUsuario($entradaNome, $entradaEmail, $entradaIdade);
    
} catch (InvalidArgumentException $erro) {
    echo "Erro: " . $erro->getMessage() . PHP_EOL;
}