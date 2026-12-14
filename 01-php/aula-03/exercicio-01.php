<?php
/*
- Crie um array contendo cinco linguagens de programação.
- Adicione mais duas linguagens ao array.
- Altere o valor do segundo elemento. [1] e nao [2]
- Exiba a quantidade total de elementos.
- Exiba todas as linguagens utilizando foreach. 
*/

$linguagens = ["C", "Rust", "PHP", "Python", "Java"];
echo "lista das Linguagens dentro do Array:\n";
foreach ($linguagens as $linguagem) {
    echo $linguagem . "\n";
}
echo "Quantidade total de Linguagens: " . count($linguagens) . "\n";
echo "Adicione Duas linguagens\n";
$userAdd = (string) readline("1: ");
$userAdd2 = (string) readline("2: ");
// poderia adicionar not in $linguangens para fazer a verificacao caso ja exista uma linguagem.
$linguagens[] = "$userAdd";
$linguagens[2] = "$userAdd2";
foreach ($linguagens as $linguagem) {
    echo $linguagem . "\n";
}
echo "*NOVA* Quantidade total de Linguagens: " . count($linguagens) . "\n";
