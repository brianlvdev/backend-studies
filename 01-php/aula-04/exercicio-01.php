<?php 
function somar(int $a, int $b){
    $res = $a + $b; 
    return $res;
}
function subtrair(int $a, int $b){
    $res = $a - $b; 
    return $res;
}
function multiplicar(int $a, int $b){
    $res = $a * $b; 
    return $res;
}
function dividir(float $a, float $b){
    if($b <= 0){
       echo"Cannot divide by zero";
       exit;
    }
    $res = $a/$b; 
    return $res;
}
function restoDividir(float $a, float $b){
    if($b <= 0){
       echo"Cannot divide by zero";
       exit;
    }
    $res = $a%$b; 
    return $res;
}
$sair = false;
while(!$sair){
    echo"digite o primeiro valor: \n";
    $a = readline("1: ");
    echo"digite o segundo valor: \n";
    $b = readline("2: ");
    if(!is_numeric($a) || !is_numeric($b)){
        echo"valor invalido, tente novamente.";
        continue;
    }else{
        $sair = true;
    }
    
}

echo"Qual operacao deseja realizar? \nSoma(+) - 1\nSub(-) - 2\nMult(*) - 3\nDiv(/) - 4\nResto(%) - 5\n";
// posso adicionar um verificador caso alguem coloque outra coisa sem ser numero aqui. é simples so nao quero perder tempo.
//
$opcao = readline(": ");
switch($opcao){
    case 1:
        echo somar($a, $b);
        break;
    case 2:
        echo subtrair($a, $b);
        break;
    case 3:
        echo multiplicar($a, $b);
        break;
    case 4:
        echo dividir($a, $b);
        break;
    case 5:
        echo restoDividir($a, $b);
        break;
    default:
        echo"valor invalido";
        break;
}




