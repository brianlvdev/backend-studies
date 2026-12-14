
<?php
//corrigido: chaves no else.
$correctUser = "Brian";
$correctPassword = "Brian123";
$logado = false;
$userBool = false; 
echo "Faca Login para prosseguir\n";
while(!$logado){
    if(!$userBool){
        $user = readline("Informe seu nome de Usuario: ");
        if($user != $correctUser){
            $userBool = false;
            echo "\nUsuario incorreto, tente novamente.\n";
            continue;
        }else{
            $userBool = True;
        }
    }
    if($userBool == true){
        $password = readline("Informe sua senha: ");
        if($password != $correctPassword){
            echo "\nSenha incorreta, tente novamente.\n";
                continue;
        }
        else{
            echo "Seja Bem vindo de volta $correctUser!\n";
            $logado = true;
        }
    }
}