<?php
echo "Media Notas\n";
$nota1 = (float) readline("Informe a Primeira nota: ");
$nota2 = (float) readline("\nInforme a Segunda nota: ");
$nota3 = (float) readline("\nInforme a Terceira nota: ");
/* n é fixo aqui -> formula: m = soma das notas / n (3) */
$media = ( $nota1 + $nota2 + $nota3) / 3;
$media  = number_format($media, 2,'.');
echo "A média foi: $media | situacao do aluno:";
if($media < 5){
    echo"(Reprovado)";
}elseif($media < 7){
    echo "(Recuperacao)";}
else{
    echo"(Aprovado)";
}

