<?php
// Login do cliente vip Brian Brian123
$correctUser = "Brian";
$correctPassword = "Brian123";
$logado = false;
$userBool = false;
$desconto = 0;
$authUser = (int)readline("Digite (1) se Já é cliente VIP | (2) se nao possui cadastro");
if($authUser == 1){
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
        }else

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
}else if($authUser == 2){
    echo"Nao é cliente VIP ainda? Tudo bem! podemos prosseguir com o cadastro\n"; 
    $newUser = readline("Digite seu nome de usuario: ");
    echo"Olá $newUser,"; 
    $newUserPassword = readline("Digite sua nova senha: ");
    $newUserPasswordAuth = readline("Digite sua senha novamente:");
    while($newUserPassword != $newUserPasswordAuth){
        echo"As senhas nao coincidem, tente novamente\n";
        $newUserPasswordAuth = readline("Digite sua senha novamente:");
    }
    echo "Seja bem vindo $newUser!";     
}

$valorCompra = (int) readline("Informe o valor da compra: ");
if ($authUser == 1) {
    $desconto = (5 / 100) ;
} else {
    $desconto = 0;
} 
$novoValor = 0;
if ($valorCompra < 100) {
    $desconto = $desconto * $valorCompra;
    $novoValor = $valorCompra - $desconto ;
    echo "Valor Final: " . $novoValor;
} else if ($valorCompra >= 100 && $valorCompra < 300) {
    $desconto = ($desconto + (5/100)) * $valorCompra;
    $novoValor = $valorCompra - $desconto ;
    echo "Valor Final: " . $novoValor;
} else if ($valorCompra >= 300 && $valorCompra < 500) {
    $desconto = ($desconto + (10/100))* $valorCompra;
    $novoValor = $valorCompra - $desconto ;
    echo "Valor Final: " . $novoValor;
} else if($valorCompra >= 500){
    $desconto = ($desconto + (15/100))* $valorCompra;
    $novoValor = $valorCompra - $desconto ;
    echo "Valor Final: " . $novoValor;
}
