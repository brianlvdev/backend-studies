<?php
declare(strict_types=1);
require_once __DIR__ . '/validacoes.php';
function criarUsuario(
    string $nome,
    string $email,
    int $idade
): array{
    $nome = normalizarNome($nome);
    $email = normalizarEmail($email);

    if (!validarEmail($email)) {
        throw new InvalidArgumentException("E-mail inválido.");
    }
    if (!validarIdade($idade)){
        throw new InvalidArgumentException("idade invalida.");
    }
    return [
        "nome" => $nome,
        "email" => $email,
        "idade" => $idade,
    ];
}
    

