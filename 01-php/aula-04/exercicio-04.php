<?php
$aluno = [
    "nome" => "",
    "notas" => [],
    "media" => 0,
    "situacao" => ""
];
function validarNota(string $entrada): bool{
    if((is_numeric($entrada) && $entrada >= 0) && $entrada <= 10){
        echo"a nota: $entrada foi adicionada\n";
        return true; 
    }
    else{
        echo"[ERROR] entrada invalida\n";
        return false;
    }
}
function calcularMedia(array $notas): float{
    if(count($notas) == 0){
        echo"erro, vetor vazio";
        return 0.0;
    }
    $media = array_sum($notas)/count($notas);

    return (float)$media;
}
function classificarAluno(float $media): string{
    if($media < 5){
        return "reprovado";
    }
    else if($media >= 5 && $media < 7){
        return "recuperacao";
    }else{
        return "aprovado";
    }

    
}
function exibirResultado(array $aluno): void{
    foreach($aluno as $key => $val){
        if(is_array($val)){
            $val = implode(", ", $val);
        }
        echo $key.":".$val."\n";
    }
}
$aluno["nome"] = readline("Digite o nome do aluno: ");

while (true) {
    $entrada = readline("Digite uma nota (ou 'sair' para encerrar): ");

    // peguei isso da net so pra testar 
    if (strtolower(trim($entrada)) === "sair") {
        break;
    }

    if (validarNota($entrada)) {
        $aluno["notas"][] = (float)$entrada;
    }
}

echo "\n--- Resultado Final ---\n";
$aluno["media"] = calcularMedia($aluno["notas"]);
$aluno["situacao"] = classificarAluno($aluno["media"]);
exibirResultado($aluno);
