//corrigido fmod -> operador (%) 
<?php
echo "Welcome to my calc in php\n";
$quit = false;
while(!$quit){
    
    $num1 = (int) readline("enter the first number: ");
    $num2 = (int) readline("enter the second number: ");
    echo "Chose an Operation:\n1 - Adition (+)\n2 - Subtraction (-)\n3 - Multiplication (*)\n4 - Division (/)\n5 - modulo (%):\n6 - quit\n";

        $op = (string) readline("option: ");
        switch($op){
        case "1":{
            $res = $num1 + $num2;
            echo "result: $res\n";
            break;
        }
        case "2":{
            $res = $num1 - $num2;
            echo "result: $res\n";
            break;
        }
        case "3":{
            $res = $num1 * $num2;
            echo "result: $res\n";
            break;
        }
        case "4":{
            if($num2 == 0){
                echo "numero invalido. denominadores negativos nao sao validos.\n";
                break;
            }
            $res = (float) $num1 / $num2;
            echo "result: $res\n";
            break;
        }
        case "5":{
            if($num2 == 0){
                echo "numero invalido. denominadores negativos nao sao validos.\n";
                break;
            }
            $res = ($num1 % $num2);
            echo "result: $res\n";
            break;
        }
        case "6":
            $quit = true;
            break;
        default:
            echo "invalid number, please select a valid one.\n";
    }
}
