<?php

$numNotas = 0;
$mediaNotas = 0;
$sistemaNotas = [];
echo"Seja bem vindo ao sistema de notas feito por: Brian Vianna\n=========================\n";
$aluno = readline("Digite o nome do aluno: ");
// poderia colocar uma verificacao caso coloque um numero ao inves de um nome real...
$numNotas = readline("Quantas notas de $aluno deseja cadastrar?: ");
// poderia colocar também uma outra verificacao como menor que 3, ja que estamos trabalhando com media...
while($numNotas <= 0){
    echo"[ERRO] O numero minimo de notas para cadastrar é 1..\n";
    $numNotas = readline("Numero de notas: \n");
}
while($numNotas > 0){
    $mediaNotas = readline("Aluno: $aluno\n Nota ($numNotas): ");
    if($mediaNotas <= 0 || $mediaNotas > 10){
        echo"valor invalido para nota.\n";
        while($mediaNotas <= 0){
        $mediaNotas = readline("Aluno: $aluno\n Nota ($numNotas): ");
        }
        continue;
    }
    if(!is_numeric($mediaNotas)){
        echo"Digite apenas numeros..\n";
        while(!is_numeric($mediaNotas)){
        $mediaNotas = readline("Aluno: $aluno\n Nota ($numNotas): ");
        }
        continue;
    }
    $mediaNotas = (float)$mediaNotas;
    $sistemaNotas[] = $mediaNotas;
    $numNotas = $numNotas - 1;
}
    
$situacaoAluno = array_sum($sistemaNotas)/count($sistemaNotas); 
echo "A media do Aluno $aluno foi: ".number_format($situacaoAluno, 2, '.')."\n";
echo"Notas do Aluno $aluno:\n";
// .number_format($media, 2,'.')
foreach($sistemaNotas as $notas){
    echo "Nota: $notas\n";

}
echo"situacao do Aluno:";
if($situacaoAluno < 5){
    echo" (Reprovado)";
}else if($situacaoAluno >= 5 && $situacaoAluno < 7){
    echo" (Recuperacao)";
}else{
    echo"(Aprovado!)";
}