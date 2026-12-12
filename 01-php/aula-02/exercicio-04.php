//corrigido condicional de numeros para as notas e um laço para a entrada de notas + number_format() direto no echo. 
<?php
echo "Media Notas\n";
$ok = false;
$nota1 = 0;
$nota2 = 0;
$nota3 = 0;

while(!$ok){
    echo "Informe o valor das notas\n";
    $nota1 = (float) readline("nota 1: \n");
    if($nota1 < 0 || $nota1 > 10 ){
        echo"valor invalido\n";
        continue;
    }
    $nota2 = (float) readline("nota 2: \n");
    if($nota2 < 0 || $nota2 > 10 ){
        echo"valor invalido\n";
        continue;
    }
    $nota3 = (float) readline("nota 3: \n");
    if($nota3 < 0 || $nota3 > 10 ){
        echo"valor invalido\n";
        continue;
    }else{
        $ok = true;
        break;
    }
}

/* n é fixo aqui -> formula: m = soma das notas / n (3) */
$media = ( $nota1 + $nota2 + $nota3) / 3;

echo "A média foi: ".number_format($media, 2,'.')."\nsituacao do aluno: ";
if($media < 5){
    echo"(Reprovado)";
}elseif($media < 7){
    echo "(Recuperacao)";}
else{
    echo"(Aprovado)";
}

