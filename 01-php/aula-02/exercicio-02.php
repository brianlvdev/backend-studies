<?php
$sair = false;
echo "Identificador de Par ou Impar\n\n";
do{
    $number = (int) readline("Digite o numero: ");
    if (($number % 2) == 0){
        echo "O Numero $number, é par\n";
    } else{
        echo "O Numero $number, é impar\n";
    }
    /* eu poderia colocar uma condicao caso o usuario escreva algo que nao seja um numero */
    /* usando if is_numeric($number) se nao for numero a saida é falsa, retornando o erro ao usuario  */
    $saida = readline("Deseja sair? (s/n)\n");
    if($saida == "s" || $saida == "S"){
        $sair = !$sair;
    }
}
while(!$sair);