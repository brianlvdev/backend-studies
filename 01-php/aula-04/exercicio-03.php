<?php
function calcularPercentual(float $valor, bool $vip): float{
    if($vip){
        $percentual = 5;
    }
    else{
        $percentual = 0;
    }
    if($valor >= 500){
        $percentual +=15;
    }else if($valor >=300 && $valor < 500){
        $percentual +=10;
    }else if($valor >= 100 && $valor < 300){
        $percentual +=5;
    }
    
    
    return (float) $percentual;
}
function calcularDesconto(float $valor, float $percentual): float{
    return ($valor * ((float)$percentual/100));

}
function calcularValorFinal(float $valor, float $desconto): float{
    return $valor-$desconto;
}
