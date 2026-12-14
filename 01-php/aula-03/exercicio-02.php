<?php
/*
Crie um programa que solicite ao usuário:
- Nome.
- Idade.
- E-mail.
- Curso.
Armazene todas as informações em um único array associativo e
utilize foreach para exibir as chaves e seus respectivos valores.
*/

// adicionei aqui pra poder colocar entrada do usuario sem ter problemas como o: "Undefined variable '$email'.intelephense(P1008)". achei que fosse a melhor solucao.
#$nome = "";
#$idade = "";
#$email = "";
#$curso = "";

$arrayAssoc = [
    "nome" => $nome = "",
    "idade" => $idade = "",
    "email" => $email = "",
    "curso" => $curso = ""
];

echo"Adicione suas informacoes ao Array\n";
foreach($arrayAssoc as $chave => $valor){
    echo $chave.": ".$valor;
    $arrayAssoc["$chave"] = readline("");
   
}
echo"============================\n";
foreach($arrayAssoc as $chave => $valor){
    
    echo $chave.": ".$valor."\n";
}




