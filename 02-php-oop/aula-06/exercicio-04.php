<?php
declare(strict_types=1);
// classe pai
class Funcionario{
    private string $nome;
    protected float $salario = 0;
    
    // metodos da classe pai
    public function __construct(string $nome, float $salario){
        if(trim($nome) === ""){ # * == -> === *
            throw new InvalidArgumentException("Nome Invalido");
        }else if($salario <= 0){ //talvez <= 0, quem tem salario de 0 ne?
            throw new InvalidArgumentException("Valor Invalido");
        }
        $this->nome = $nome;
        $this->salario = $salario;
    }
    public function getNome():string{
        return $this->nome;
    }
    public function getSalario():float{
        return $this->salario;
    }
}
// classes filhas 
class Gerente extends Funcionario{
    public function aplicarBonus():void{
        $this->salario += ($this->salario * 0.10);
    }
}

class Desenvolvedor extends Funcionario{
    public function aplicarAumento(float $aumento):void{
        if($aumento <= 0){
            throw new InvalidArgumentException("Valor Invalido");
        }
        $this->salario += ($this->salario*($aumento/100));
    }
}
$gerente = new Gerente("Gerente Regional:", 5000);
$dev = new Desenvolvedor("Dev:", 3000);

echo "Salario:".$gerente->getSalario().PHP_EOL;
echo "Salario:".$dev->getSalario().PHP_EOL;


$gerente->aplicarBonus();
$dev->aplicarAumento(20);

echo "Pós\n"."Salario:".$gerente->getSalario().PHP_EOL;
echo "Salario:".$dev->getSalario().PHP_EOL;



