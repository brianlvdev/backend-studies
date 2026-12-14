<?php

function validarNota(string $entrada): bool{
    
    return (is_numeric($entrada) && $entrada > 0 && $entrada < 10);
}
$entrada = readline("escreva um numero: ");
echo validarNota($entrada);