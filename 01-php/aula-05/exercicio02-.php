<?php
// talvez nao seja necessario o declare aqui, mas ele me ajuda a previnir entradas como "banana" porem pode dar errado caso o usuario escreva um numero que nao seja float.
// pergunta, caso a validacao do filter_var($entradas, validade_)
declare( strict_types = 1 );
function dividir(float $a, float $b): float{
    return (float)$a/$b;
}
$entrada1 = 3;
$entrada2 = 2;
// isso aqui permite apenas float? filter_var($entrada1, FILTER_VALIDATE_FLOAT);
// se sim, eu trocaria e deixaria apenas o declare ST = 1 + validacao numerica is numeric, falso quebra o laco, true manda pra func.
// validacao se é ou nao numero is_numeric + filter_var.... valdate...float... se nao for numero da como entrada invalida e finaliza o programa, ou retorna na caixa de entrada
// codigo para fazer a conversao (posso passar por os argumetos apos validar que sao realmente numeros fazendo o cast para float($a,$b)).
try {
    echo dividir($entrada1, $entrada2);

}   catch (invalidArgumentException $erro) {
        echo $erro->getMessage();
    }
