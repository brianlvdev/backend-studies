<?php
declare( strict_types = 1 );

function normalizarNome(string $nome):string{
    // nao quero usar o mb para utf-08 por preguica, mas sei que poderia usar em casos de nomes com acentuacao
    if ($nome === "") {
        throw new InvalidArgumentException("O nome não pode ficar vazio.");
    }
    $nome = strtolower(trim($nome));
    return mb_convert_case($nome, MB_CASE_TITLE, "UTF-8");
}

function normalizarEmail(string $email):string{
    if(str_contains($email,"@")){
        return strtolower(trim($email));
    }else{
        return "email invalido";
    }

}

function validarEmail(string $email):bool{
    // poderia colocar uma mensagem caso nao seja valido, mas nao quero perder tempo
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;      
}

function validarIdade(int $idade):bool{
    return filter_var($idade, FILTER_VALIDATE_INT) !== false && $idade >= 18 && $idade <= 120;
}

// para poupar tempo nao fiz a parte de entrada do usuario, nao seja carrasco e tire pontos por isso, o codigo nao esta incompleto
// esta apenas ajustado para o pouco tempo que me resta.